<?php

namespace App\Events;

use App\Models\EventAttendance;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceRegistered
{
    use Dispatchable, SerializesModels;

    public function __construct(public EventAttendance $attendance) {}
}
