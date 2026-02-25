<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LeadController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Lead::with('creator')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('search')) {
            $s = "%{$request->search}%";
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', $s)
                  ->orWhere('last_name', 'like', $s)
                  ->orWhere('email', 'like', $s)
                  ->orWhere('phone', 'like', $s);
            });
        }

        $leads = $query->paginate($request->integer('per_page', 20));

        return response()->json($leads);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:leads,email',
            'phone'         => 'nullable|string|max:30',
            'source'        => 'nullable|string|max:100',
            'status'        => 'nullable|in:nouveau,contacté,intéressé,converti,perdu',
            'notes'         => 'nullable|string',
            'consent_email' => 'boolean',
        ]);

        $data['created_by'] = $request->user()->id;
        $lead = Lead::create($data);

        return response()->json($lead->load('creator'), 201);
    }

    public function show(Lead $lead): JsonResponse
    {
        $lead->load([
            'creator',
            'calls.user',
            'appointments.user',
            'emails.template',
            'reminders',
        ]);

        return response()->json($lead);
    }

    public function update(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'first_name'    => 'sometimes|string|max:100',
            'last_name'     => 'sometimes|string|max:100',
            'email'         => "sometimes|email|unique:leads,email,{$lead->id}",
            'phone'         => 'nullable|string|max:30',
            'source'        => 'nullable|string|max:100',
            'status'        => 'nullable|in:nouveau,contacté,intéressé,converti,perdu',
            'notes'         => 'nullable|string',
            'consent_email' => 'boolean',
        ]);

        $lead->update($data);

        return response()->json($lead->load('creator'));
    }

    public function destroy(Lead $lead): JsonResponse
    {
        // RGPD : anonymise par défaut ; passer ?hard=1 pour suppression physique
        if (request()->boolean('hard')) {
            $lead->delete();
        } else {
            $lead->anonymise();
        }

        return response()->json(['message' => 'Lead supprimé / anonymisé avec succès.']);
    }
}
