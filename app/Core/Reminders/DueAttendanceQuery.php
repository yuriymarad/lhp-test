<?php

namespace App\Core\Reminders;

use App\Enums\ReminderWindow;
use App\Models\EventAttendance;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class DueAttendanceQuery
{
    public function forWindow(ReminderWindow $window, ?CarbonImmutable $now = null): Builder
    {
        $now = $now ?? CarbonImmutable::now();
        $cutoff = $now->addHours($window->hoursBefore());

        return EventAttendance::query()
            ->with('event')
            ->whereNull($window->sentColumn())
            ->whereHas('event', function (Builder $query) use ($now, $cutoff): void {
                $query
                    ->where('status', '!=', 'cancelled')
                    ->where('created_time', '>', $now->getTimestamp())
                    ->where('created_time', '<=', $cutoff->getTimestamp());
            });
    }
}
