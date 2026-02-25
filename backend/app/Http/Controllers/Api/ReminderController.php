<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendReminderEmail;
use App\Models\Lead;
use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Reminder::with(['lead', 'call'])->orderBy('scheduled_for');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('due_before')) {
            $query->where('scheduled_for', '<=', $request->due_before);
        }

        return response()->json($query->paginate(30));
    }

    public function store(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'type'          => 'required|in:J+2,J+7,J+21,custom',
            'scheduled_for' => 'required|date|after:now',
        ]);

        $data['lead_id'] = $lead->id;
        $data['status']  = 'scheduled';

        $reminder = Reminder::create($data);

        return response()->json($reminder, 201);
    }

    public function destroy(Reminder $reminder): JsonResponse
    {
        $reminder->update(['status' => 'cancelled']);
        return response()->json(['message' => 'Relance annulée.']);
    }

    /**
     * Endpoint interne — déclenche manuellement le traitement des relances
     * Protégé par un token interne (header X-Internal-Token)
     */
    public function run(Request $request): JsonResponse
    {
        if ($request->header('X-Internal-Token') !== config('app.internal_token')) {
            abort(403, 'Non autorisé.');
        }

        $count = 0;
        Reminder::where('status', 'scheduled')
            ->where('scheduled_for', '<=', now())
            ->with(['lead', 'call'])
            ->chunk(50, function ($reminders) use (&$count) {
                foreach ($reminders as $reminder) {
                    SendReminderEmail::dispatch($reminder);
                    $count++;
                }
            });

        return response()->json(['dispatched' => $count]);
    }
}
