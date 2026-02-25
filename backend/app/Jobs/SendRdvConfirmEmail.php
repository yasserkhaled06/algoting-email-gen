<?php

namespace App\Jobs;

use App\Mail\RdvConfirmMail;
use App\Models\Appointment;
use App\Models\Email;
use App\Models\EmailTemplate;
use App\Services\ICalGenerator;
use App\Services\TemplateResolver;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendRdvConfirmEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public Appointment $appointment) {}

    /**
     * Execute the job.
     */
    public function handle(TemplateResolver $resolver, ICalGenerator $icalGenerator): void
    {
        $lead = $this->appointment->lead;

        if (! $lead->consent_email) {
            return;
        }

        $template = EmailTemplate::where('category', 'rdv')
            ->where('is_active', true)
            ->first();

        if (! $template) {
            Log::warning("No active rdv template found for appointment #{$this->appointment->id}");
            return;
        }

        $data = [
            'lead.first_name' => $lead->first_name,
            'lead.last_name'  => $lead->last_name,
            'appointment.scheduled_at_formatted' => $this->appointment->scheduled_at->format('d/m/Y à H:i'),
            'appointment.location' => $this->appointment->location ?? 'Non spécifié',
            'appointment.meet_url' => $this->appointment->meet_url,
            'user.name' => $this->appointment->user->name,
        ];

        $subject = $resolver->resolve($template->subject, $data);
        $body = $resolver->resolve($template->body_html, $data);
        $icalContent = $icalGenerator->generateForAppointment($this->appointment);

        $emailLog = Email::create([
            'lead_id'     => $lead->id,
            'template_id' => $template->id,
            'subject'     => $subject,
            'body'        => $body,
            'status'      => 'queued',
        ]);

        try {
            Mail::to($lead->email)->send(new RdvConfirmMail($subject, $body, $icalContent));

            $emailLog->update([
                'status'  => 'sent',
                'sent_at' => now(),
                'attempts' => 1,
            ]);
        } catch (Exception $e) {
            $emailLog->increment('attempts');
            $emailLog->update(['error_message' => $e->getMessage()]);
            throw $e;
        }
    }
}
