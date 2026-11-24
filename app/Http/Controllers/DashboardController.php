<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isCounselor()) {
            $ownReferrals = Referral::query()->whereBelongsTo($user, 'counselor');

            return view('dashboard.counselor', [
                'pendingReferrals' => (clone $ownReferrals)
                    ->with('student')
                    ->where('status', 'menunggu')
                    ->latest()
                    ->limit(5)
                    ->get(),
                'pendingCount' => (clone $ownReferrals)->where('status', 'menunggu')->count(),
                'scheduledCount' => (clone $ownReferrals)->where('status', 'dijadwalkan')->count(),
                'completedCount' => (clone $ownReferrals)->where('status', 'selesai')->count(),
                'servicePlanCount' => $user->servicePlans()->count(),
            ]);
        }

        return view('dashboard.student', [
            'latestAssessment' => $user->latestAssessment,
            'referrals' => $user->referrals()->latest()->limit(3)->get(),
            'nextMeeting' => $user->referrals()
                ->with('counselor')
                ->where('status', 'dijadwalkan')
                ->where('scheduled_at', '>=', now()->startOfDay())
                ->orderBy('scheduled_at')
                ->first(),
        ]);
    }
}
