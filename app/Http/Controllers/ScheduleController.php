<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Agenda of scheduled counselling meetings: a guru BK sees meetings with their students,
 * a student sees their own meetings with guru BK.
 */
class ScheduleController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isCounselor = $user->isCounselor();

        $meetings = Referral::query()
            ->with($isCounselor ? 'student' : 'counselor')
            ->where($isCounselor ? 'counselor_id' : 'student_id', $user->id)
            ->where('status', 'dijadwalkan')
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')
            ->get();

        $today = now()->startOfDay();

        return view('schedule.index', [
            'isCounselor' => $isCounselor,
            'upcomingByDay' => $meetings
                ->filter(fn (Referral $meeting): bool => $meeting->scheduled_at->gte($today))
                ->groupBy(fn (Referral $meeting): string => $meeting->scheduled_at->toDateString()),
            'overdue' => $meetings->filter(fn (Referral $meeting): bool => $meeting->scheduled_at->lt($today))->values(),
        ]);
    }
}
