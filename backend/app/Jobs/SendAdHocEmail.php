<?php

namespace App\Jobs;

use App\Models\Email;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAdHocEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public Email $email) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $lead = $this->email->lead;

        if (! $lead->consent_email) {
            $this->email->update(['status' => 'failed', 'error_message' => 'No RGPD consent.']);
            return;
        }

        try {
            Mail::html($this->email->body, function ($message) {
                $message->to($this->email->lead->email)
                    ->subject($this->email->subject);
            });

            $this->email->update([
                'status'  => 'sent',
                'sent_at' => now(),
                'attempts' => $this->email->attempts + 1,
            ]);
        } catch (Exception $e) {
            $this->email->increment('attempts');
            $this->email->update(['error_message' => $e->getMessage()]);
            throw $e;
        }
    }
}
