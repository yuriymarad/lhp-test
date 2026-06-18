<?php

namespace App\Listeners;

use App\Events\AttendanceRegistered;
use App\Mail\AttendanceConfirmationMail;
use Illuminate\Support\Facades\Mail;

class SendAttendanceConfirmation
{
    public function handle(AttendanceRegistered $event): void
    {
        $attendance = $event->attendance;

        Mail::to($attendance->email, $attendance->name)
            ->send(new AttendanceConfirmationMail($attendance));
    }
}
