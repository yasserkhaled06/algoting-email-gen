<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendRdvConfirmEmail;
use App\Models\Appointment;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Lead $lead): JsonResponse
    {
        return response()->json($lead->appointments()->with('user')->get());
    }

    public function store(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'scheduled_at' => 'required|date|after:now',
            'location'     => 'nullable|string|max:255',
            'meet_url'     => 'nullable|url|max:500',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['lead_id'] = $lead->id;

        $appointment = Appointment::create($data);

        // Mettre à jour le statut du lead
        $lead->update(['status' => 'contacté']);

        // Déclencher email de confirmation RDV
        SendRdvConfirmEmail::dispatch($appointment);

        return response()->json($appointment->load('user'), 201);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $data = $request->validate([
            'scheduled_at' => 'sometimes|date',
            'location'     => 'nullable|string|max:255',
            'meet_url'     => 'nullable|url|max:500',
            'status'       => 'sometimes|in:confirmé,annulé,effectué',
        ]);

        $appointment->update($data);

        return response()->json($appointment->load(['user', 'lead']));
    }
}
