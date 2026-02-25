<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderEmail;
use App\Models\Reminder;
use Illuminate\Console\Command;

class ProcessReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatches scheduled reminders that are due.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Processing reminders...');

        $count = 0;
        Reminder::where('status', 'scheduled')
            ->where('scheduled_for', '<=', now())
            ->with(['lead', 'call'])
            ->chunk(50, function ($reminders) use (&$count) {
                foreach ($reminders as $reminder) {
                    SendReminderEmail::dispatch($reminder);
                    $count++;
                }
            });

        $this->info("Dispatched {$count} reminders.");
    }
}
