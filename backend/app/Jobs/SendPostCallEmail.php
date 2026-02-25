<?php

namespace App\Jobs;

use App\Mail\PostCallMail;
use App\Models\Call;
use App\Models\Email;
use App\Models\EmailTemplate;
use App\Services\TemplateResolver;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendPostCallEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public Call $call) {}

    /**
     * Execute the job.
     */
    public function handle(TemplateResolver $resolver): void
    {
        $lead = $this->call->lead;

        if (! $lead->consent_email) {
            return;
        }

        $template = EmailTemplate::where('category', 'post_call')
            ->where('is_active', true)
            ->first();

        if (! $template) {
            Log::warning("No active post_call template found for call #{$this->call->id}");
            return;
        }

        $data = [
            'lead.first_name' => $lead->first_name,
            'lead.last_name'  => $lead->last_name,
            'call.call_time'  => $this->call->call_time->format('d/m/Y à H:i'),
            'call.note'       => $this->call->note,
            'user.name'       => $this->call->user->name,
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
            Mail::to($lead->email)->send(new PostCallMail($subject, $body));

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
