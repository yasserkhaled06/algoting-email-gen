<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Email;
use App\Models\Lead;
use App\Models\Reminder;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'leads' => [
                'total'       => Lead::count(),
                'nouveau'     => Lead::where('status', 'nouveau')->count(),
                'intéressé'   => Lead::where('status', 'intéressé')->count(),
                'converti'    => Lead::where('status', 'converti')->count(),
                'recent'      => Lead::with('creator')->orderByDesc('created_at')->limit(5)->get(),
            ],
            'reminders' => [
                'due_today'   => Reminder::where('status', 'scheduled')
                                    ->whereDate('scheduled_for', today())
                                    ->count(),
                'overdue'     => Reminder::where('status', 'scheduled')
                                    ->where('scheduled_for', '<', today())
                                    ->count(),
                'upcoming'    => Reminder::with('lead')
                                    ->where('status', 'scheduled')
                                    ->where('scheduled_for', '>=', now())
                                    ->orderBy('scheduled_for')
                                    ->limit(10)
                                    ->get(),
            ],
            'emails' => [
                'queued'  => Email::where('status', 'queued')->count(),
                'sent_today' => Email::where('status', 'sent')
                                    ->whereDate('sent_at', today())
                                    ->count(),
                'failed'  => Email::where('status', 'failed')->count(),
            ],
        ]);
    }
}
