<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendAdHocEmail;
use App\Models\Email;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function indexForLead(Lead $lead): JsonResponse
    {
        return response()->json(
            $lead->emails()->with('template')->paginate(20)
        );
    }

    public function index(Request $request): JsonResponse
    {
        $query = Email::with(['lead', 'template'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        return response()->json($query->paginate(30));
    }

    public function send(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'template_id'   => 'nullable|exists:email_templates,id',
            'subject'       => 'required_without:template_id|string|max:255',
            'body_html'     => 'required_without:template_id|string',
            'scheduled_for' => 'nullable|date|after:now',
        ]);

        $data['lead_id'] = $lead->id;
        $data['status']  = 'queued';

        $email = Email::create($data);

        // Dispatcher immédiatement ou à la date programmée
        $delay = isset($data['scheduled_for'])
            ? now()->diffInSeconds($data['scheduled_for'])
            : 0;

        SendAdHocEmail::dispatch($email)->delay($delay);

        return response()->json($email, 202);
    }
}
