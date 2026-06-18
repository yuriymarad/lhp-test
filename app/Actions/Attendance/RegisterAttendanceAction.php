<?php

namespace App\Actions\Attendance;

use App\Data\RegisterAttendanceData;
use App\Events\AttendanceRegistered;
use App\Models\Event;
use App\Models\EventAttendance;

class RegisterAttendanceAction
{
    public function handle(Event $event, RegisterAttendanceData $data): EventAttendance
    {
        $attendance = $event->attendances()->firstOrCreate(
            ['email' => $data->email],
            ['name' => $data->name],
        );

        if ($attendance->wasRecentlyCreated) {
            AttendanceRegistered::dispatch($attendance);
        }

        return $attendance;
    }
}
