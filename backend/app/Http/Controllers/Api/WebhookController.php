<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Email;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Webhooks Mailgun (delivered, bounced, complained, unsubscribed)
     */
    public function mailgun(Request $request): JsonResponse
    {
        // Vérification signature Mailgun
        $signature = $request->input('signature', []);
        $token     = $signature['token']     ?? '';
        $timestamp = $signature['timestamp'] ?? '';
        $sig       = $signature['signature'] ?? '';

        $expected = hash_hmac('sha256', $timestamp . $token, config('services.mailgun.secret'));

        if (! hash_equals($expected, $sig)) {
            Log::warning('Mailgun webhook: signature invalide');
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $event    = $request->input('event-data.event');
        $msgId    = $request->input('event-data.message.headers.message-id');
        $email    = $request->input('event-data.recipient');

        Log::info("Mailgun event: {$event} for {$email}");

        match ($event) {
            'delivered'    => $this->markDelivered($email),
            'bounced',
            'failed'       => $this->markBounced($email),
            'unsubscribed' => $this->markUnsubscribed($email),
            default        => null,
        };

        return response()->json(['status' => 'ok']);
    }

    /**
     * Webhooks SendGrid
     */
    public function sendgrid(Request $request): JsonResponse
    {
        $events = $request->json()->all();

        foreach ($events as $event) {
            $type  = $event['event']   ?? '';
            $email = $event['email']   ?? '';

            match ($type) {
                'delivered' => $this->markDelivered($email),
                'bounce',
                'blocked'   => $this->markBounced($email),
                'unsubscribe' => $this->markUnsubscribed($email),
                default     => null,
            };
        }

        return response()->json(['status' => 'ok']);
    }

    private function markDelivered(string $email): void
    {
        Email::whereHas('lead', fn($q) => $q->where('email', $email))
            ->where('status', 'queued')
            ->update(['status' => 'sent', 'sent_at' => now()]);
    }

    private function markBounced(string $email): void
    {
        Email::whereHas('lead', fn($q) => $q->where('email', $email))
            ->update(['status' => 'bounced']);
    }

    private function markUnsubscribed(string $email): void
    {
        \App\Models\Lead::where('email', $email)
            ->update(['consent_email' => false]);
    }
}
