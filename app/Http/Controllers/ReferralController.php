<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReferralController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $status = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Referral::FILTER_STATUSES))],
        ])['status'] ?? null;

        if ($user->isCounselor()) {
            return view('referrals.counselor', [
                'referrals' => Referral::query()
                    ->with(['student', 'student.latestAssessment'])
                    ->where(fn (Builder $query) => $this->visibleTo($query, $user))
                    ->when($status, fn ($query, string $status) => $query->where('status', $status))
                    ->orderByRaw("case status when 'menunggu' then 0 when 'dijadwalkan' then 1 else 2 end")
                    ->latest()
                    ->get(),
                'status' => $status,
            ]);
        }

        return view('referrals.student', [
            'referrals' => $user->referrals()
                ->with('counselor')
                ->when($status, fn ($query, string $status) => $query->where('status', $status))
                ->latest()
                ->get(),
            'status' => $status,
        ]);
    }

    public function create(Request $request): View
    {
        $source = $request->query('sumber');

        return view('referrals.create', [
            'source' => array_key_exists((string) $source, Referral::SOURCES) ? $source : 'manual',
            'topic' => (string) $request->query('topik', ''),
            'counselors' => User::query()->where('role', User::ROLE_COUNSELOR)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'counselor_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', User::ROLE_COUNSELOR),
            ],
            'source' => ['required', Rule::in(array_keys(Referral::SOURCES))],
            'topic' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            'preferred_contact' => ['nullable', 'string', 'max:150'],
        ], [
            'counselor_id.required' => 'Pilih guru BK yang ingin kamu temui.',
            'counselor_id.exists' => 'Guru BK yang dipilih tidak ditemukan.',
        ]);

        $request->user()->referrals()->create($validated);

        return redirect()->route('referrals.index')
            ->with('status', 'Permintaan rujukan terkirim. Guru BK yang kamu pilih akan menghubungimu.');
    }

    public function update(Request $request, Referral $referral): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $referral->counselor_id === null || $referral->counselor_id === $user->id,
            403,
            'Rujukan ini ditujukan kepada guru BK lain.',
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Referral::RESPONSE_STATUSES))],
            'scheduled_at' => ['nullable', 'required_if:status,dijadwalkan', 'date'],
            'counselor_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $referral->update([...$validated, 'counselor_id' => $user->id]);

        return back()->with('status', "Rujukan dari {$referral->student->name} diperbarui.");
    }

    /**
     * A guru BK sees referrals addressed to them, plus older referrals created before students
     * chose a guru BK (no counselor yet), so those are not lost.
     *
     * @param  Builder<Referral>  $query
     */
    private function visibleTo(Builder $query, User $counselor): void
    {
        $query->whereBelongsTo($counselor, 'counselor')->orWhereNull('counselor_id');
    }
}
