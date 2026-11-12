<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Referral recap for a guru BK over a chosen period, viewable, printable, and downloadable as CSV.
 */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $until] = $this->period($request);
        $referrals = $this->referrals($request->user(), $from, $until);

        return view('reports.index', [
            'from' => $from,
            'until' => $until,
            'referrals' => $referrals,
            'statusCounts' => collect(Referral::STATUSES)->map(fn (string $label, string $status): int => $referrals->where('status', $status)->count()),
            'sourceCounts' => collect(Referral::SOURCES)->map(fn (string $label, string $source): int => $referrals->where('source', $source)->count()),
            'studentCount' => $referrals->pluck('student_id')->unique()->count(),
            'presets' => [
                'Bulan ini' => [now()->startOfMonth(), now()->endOfMonth()],
                'Bulan lalu' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
                'Tahun ini' => [now()->startOfYear(), now()->endOfYear()],
            ],
        ]);
    }

    public function download(Request $request): StreamedResponse
    {
        [$from, $until] = $this->period($request);
        $referrals = $this->referrals($request->user(), $from, $until);
        $filename = 'rekap-rujukan-'.$from->toDateString().'-sd-'.$until->toDateString().'.csv';

        return response()->streamDownload(function () use ($referrals): void {
            $output = fopen('php://output', 'w');

            // UTF-8 BOM so Excel reads names correctly; semicolons match Excel's Indonesian locale.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['No', 'Tanggal diajukan', 'Nama siswa', 'Kelas', 'Topik', 'Asal rujukan', 'Status', 'Jadwal pertemuan', 'Catatan guru BK'], ';', escape: '');

            foreach ($referrals->values() as $index => $referral) {
                fputcsv($output, [
                    $index + 1,
                    $referral->created_at->format('Y-m-d H:i'),
                    $referral->student->name,
                    $referral->student->class_name ?? '',
                    $referral->topic,
                    $referral->sourceLabel(),
                    $referral->statusLabel(),
                    $referral->scheduled_at?->format('Y-m-d H:i') ?? '',
                    $referral->counselor_note ?? '',
                ], ';', escape: '');
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * The requested period, defaulting to the current month.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function period(Request $request): array
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        return [
            isset($validated['dari']) ? Carbon::parse($validated['dari'])->startOfDay() : now()->startOfMonth(),
            isset($validated['sampai']) ? Carbon::parse($validated['sampai'])->endOfDay() : now()->endOfMonth(),
        ];
    }

    /**
     * Referrals addressed to the guru BK and submitted within the period, oldest first.
     *
     * @return Collection<int, Referral>
     */
    private function referrals(User $counselor, Carbon $from, Carbon $until): Collection
    {
        return Referral::query()
            ->with('student')
            ->whereBelongsTo($counselor, 'counselor')
            ->whereBetween('created_at', [$from, $until])
            ->oldest()
            ->get();
    }
}
