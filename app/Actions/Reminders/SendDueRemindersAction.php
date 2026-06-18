<?php

namespace App\Actions\Reminders;

use App\Core\Reminders\DueAttendanceQuery;
use App\Enums\ReminderWindow;
use App\Mail\EventReminderMail;
use App\Models\EventAttendance;
use Illuminate\Support\Facades\Mail;

class SendDueRemindersAction
{
    public function __construct(private DueAttendanceQuery $dueAttendances) {}

    public function handle(): int
    {
        $sent = 0;

        foreach (ReminderWindow::cases() as $window) {
            $this->dueAttendances->forWindow($window)
                ->chunkById(200, function ($attendances) use ($window, &$sent): void {
                    foreach ($attendances as $attendance) {
                        $this->remind($attendance, $window);
                        $sent++;
                    }
                });
        }

        return $sent;
    }

    private function remind(EventAttendance $attendance, ReminderWindow $window): void
    {
        Mail::to($attendance->email, $attendance->name)
            ->send(new EventReminderMail($attendance, $window));

        $attendance->forceFill([$window->sentColumn() => now()])->save();
    }
}
