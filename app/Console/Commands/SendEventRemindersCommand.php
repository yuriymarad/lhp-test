<?php

namespace App\Console\Commands;

use App\Actions\Reminders\SendDueRemindersAction;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('events:send-reminders')]
#[Description('Send any due 3-day and 24-hour event reminder emails to attendees')]
class SendEventRemindersCommand extends Command
{
    public function handle(SendDueRemindersAction $action): int
    {
        $sent = $action->handle();

        $this->info("Dispatched {$sent} reminder email(s).");

        return self::SUCCESS;
    }
}
