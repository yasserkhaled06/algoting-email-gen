<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Services\TemplateResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailTemplateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = EmailTemplate::with('creator')->orderByDesc('updated_at');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'           => 'required|string|max:191',
            'subject'        => 'required|string|max:255',
            'body_html'      => 'required|string',
            'body_text'      => 'nullable|string',
            'variables_json' => 'nullable|array',
            'category'       => 'required|in:post_call,confirmation,rdv,relance,custom',
            'is_active'      => 'boolean',
        ]);

        $data['created_by'] = $request->user()->id;
        $template = EmailTemplate::create($data);

        return response()->json($template->load('creator'), 201);
    }

    public function show(EmailTemplate $emailTemplate): JsonResponse
    {
        return response()->json($emailTemplate->load('creator'));
    }

    public function update(Request $request, EmailTemplate $emailTemplate): JsonResponse
    {
        $data = $request->validate([
            'name'           => 'sometimes|string|max:191',
            'subject'        => 'sometimes|string|max:255',
            'body_html'      => 'sometimes|string',
            'body_text'      => 'nullable|string',
            'variables_json' => 'nullable|array',
            'category'       => 'sometimes|in:post_call,confirmation,rdv,relance,custom',
            'is_active'      => 'boolean',
        ]);

        // Incrémenter la version lors d'une modification du corps
        if (isset($data['body_html'])) {
            $data['version'] = $emailTemplate->version + 1;
        }

        $emailTemplate->update($data);

        return response()->json($emailTemplate->load('creator'));
    }

    public function destroy(EmailTemplate $emailTemplate): JsonResponse
    {
        $emailTemplate->update(['is_active' => false]);
        return response()->json(['message' => 'Template désactivé.']);
    }

    public function preview(Request $request, EmailTemplate $emailTemplate): JsonResponse
    {
        $sampleData = $request->input('sample_data', []);
        $resolver   = new TemplateResolver();

        return response()->json([
            'subject'   => $resolver->resolve($emailTemplate->subject, $sampleData),
            'body_html' => $resolver->resolve($emailTemplate->body_html, $sampleData),
        ]);
    }

    public function testSend(Request $request, EmailTemplate $emailTemplate): JsonResponse
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $sampleData = [
            'lead.first_name'            => 'Jean',
            'lead.last_name'             => 'Dupont',
            'call.call_time'             => now()->format('d/m/Y à H:i'),
            'call.note'                  => 'Besoin d\'une solution CRM sur mesure.',
            'lead.notes'                 => 'Chantier de rénovation.',
            'appointment.scheduled_at_formatted' => now()->addDays(3)->format('d/m/Y à H:i'),
            'appointment.location'       => 'Paris 8ème',
            'user.name'                  => 'Marie Martin',
            'company.booking_url'        => config('app.booking_url'),
            'reminder.label'             => 'J+2',
        ];

        $resolver = new TemplateResolver();
        $subject  = $resolver->resolve($emailTemplate->subject, $sampleData);
        $body     = $resolver->resolve($emailTemplate->body_html, $sampleData);

        Mail::html($body, function ($message) use ($request, $subject) {
            $message->to($request->test_email)->subject("[TEST] {$subject}");
        });

        return response()->json(['message' => "Email test envoyé à {$request->test_email}"]);
    }
}
