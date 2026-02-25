<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendPostCallEmail;
use App\Models\Call;
use App\Models\Lead;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index(Lead $lead): JsonResponse
    {
        return response()->json($lead->calls()->with('user')->get());
    }

    public function store(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'note'      => 'nullable|string',
            'call_time' => 'required|date',
            'duration'  => 'nullable|integer|min:0',
            'outcome'   => 'required|in:pas de réponse,intéressé,pas intéressé,à rappeler',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['lead_id'] = $lead->id;

        $call = Call::create($data);

        // Mettre à jour le statut du lead
        if ($data['outcome'] === 'intéressé') {
            $lead->update(['status' => 'intéressé']);
        } elseif ($data['outcome'] === 'pas intéressé') {
            $lead->update(['status' => 'perdu']);
        } elseif ($data['outcome'] === 'contacté') {
            $lead->update(['status' => 'contacté']);
        }

        // Déclencher email post-appel + relances si outcome = intéressé
        if ($data['outcome'] === 'intéressé') {
            $callTime = Carbon::parse($data['call_time']);

            foreach ([2, 7, 21] as $days) {
                Reminder::create([
                    'lead_id'       => $lead->id,
                    'call_id'       => $call->id,
                    'type'          => "J+{$days}",
                    'scheduled_for' => $callTime->copy()->addDays($days),
                    'status'        => 'scheduled',
                ]);
            }

            // Email post-appel immédiat (dispatché dans la queue)
            SendPostCallEmail::dispatch($call);
        }

        return response()->json($call->load('user'), 201);
    }

    public function show(Call $call): JsonResponse
    {
        return response()->json($call->load(['user', 'lead', 'reminders']));
    }
}
