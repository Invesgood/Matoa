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
            return view('dashboard.counselor', [
                'pendingReferrals' => Referral::query()
                    ->with('student')
                    ->where('status', 'menunggu')
                    ->latest()
                    ->limit(5)
                    ->get(),
                'pendingCount' => Referral::query()->where('status', 'menunggu')->count(),
                'servicePlanCount' => $user->servicePlans()->count(),
            ]);
        }

        return view('dashboard.student', [
            'latestAssessment' => $user->latestAssessment,
            'referrals' => $user->referrals()->latest()->limit(3)->get(),
        ]);
    }
}
