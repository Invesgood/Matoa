<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReferralController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isCounselor()) {
            $status = $request->validate([
                'status' => ['nullable', Rule::in(array_keys(Referral::STATUSES))],
            ])['status'] ?? null;

            return view('referrals.counselor', [
                'referrals' => Referral::query()
                    ->with(['student', 'student.latestAssessment', 'counselor'])
                    ->when($status, fn ($query, string $status) => $query->where('status', $status))
                    ->orderByRaw("case status when 'menunggu' then 0 when 'dijadwalkan' then 1 else 2 end")
                    ->latest()
                    ->get(),
                'status' => $status,
            ]);
        }

        return view('referrals.student', [
            'referrals' => $user->referrals()->with('counselor')->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $source = $request->query('sumber');

        return view('referrals.create', [
            'source' => array_key_exists((string) $source, Referral::SOURCES) ? $source : 'manual',
            'topic' => (string) $request->query('topik', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source' => ['required', Rule::in(array_keys(Referral::SOURCES))],
            'topic' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            'preferred_contact' => ['nullable', 'string', 'max:150'],
        ]);

        $request->user()->referrals()->create($validated);

        return redirect()->route('referrals.index')
            ->with('status', 'Permintaan rujukan terkirim. Guru BK akan menghubungimu.');
    }

    public function update(Request $request, Referral $referral): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Referral::STATUSES))],
            'scheduled_at' => ['nullable', 'date'],
            'counselor_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $referral->update([...$validated, 'counselor_id' => $request->user()->id]);

        return back()->with('status', "Rujukan dari {$referral->student->name} diperbarui.");
    }
}
