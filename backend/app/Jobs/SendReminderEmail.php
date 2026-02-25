<?php

namespace App\Jobs;

use App\Mail\AdminFailureNotification;
use App\Mail\ReminderMail;
use App\Models\Email;
use App\Models\EmailTemplate;
use App\Models\Reminder;
use App\Services\TemplateResolver;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendReminderEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public Reminder $reminder) {}

    /**
     * Execute the job.
     */
    public function handle(TemplateResolver $resolver): void
    {
        $lead = $this->reminder->lead;

        if (! $lead->consent_email) {
            $this->reminder->update(['status' => 'cancelled']);
            return;
        }

        $template = EmailTemplate::where('category', 'relance')
            ->where('is_active', true)
            ->first();

        if (! $template) {
            Log::warning("No active relance template found for reminder #{$this->reminder->id}");
            return;
        }

        $data = [
            'lead.first_name' => $lead->first_name,
            'lead.last_name'  => $lead->last_name,
            'call.call_time_short' => optional($this->reminder->call)->call_time?->format('d/m/Y'),
            'reminder.label' => $this->reminder->type,
            'user.name' => optional($this->reminder->lead->creator)->name,
            'company.booking_url' => config('app.booking_url'),
            'unsubscribe_url' => route('unsubscribe', ['token' => $lead->unsubscribe_token]),
        ];

        $subject = $resolver->resolve($template->subject, $data);
        $body = $resolver->resolve($template->body_html, $data);

        $emailLog = Email::create([
            'lead_id'     => $lead->id,
            'template_id' => $template->id,
            'subject'     => $subject,
            'body'        => $body,
            'status'      => 'queued',
        ]);

        try {
            Mail::to($lead->email)->send(new ReminderMail($lead, $subject, $body));

            $emailLog->update([
                'status'  => 'sent',
                'sent_at' => now(),
                'attempts' => 1,
            ]);
            $this->reminder->update(['status' => 'sent', 'email_id' => $emailLog->id]);
        } catch (Exception $e) {
            $emailLog->increment('attempts');
            $emailLog->update(['error_message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $this->reminder->update(['status' => 'failed']);
        
        // Notify admin
        Mail::to(config('mail.admin_address'))
            ->send(new AdminFailureNotification($this->reminder->lead, $exception));
    }
}
