<?php

namespace App\Enums;

enum ReminderWindow: string
{
    case ThreeDays = 'three_days';
    case OneDay = 'one_day';

    public function hoursBefore(): int
    {
        return match ($this) {
            self::ThreeDays => 72,
            self::OneDay => 24,
        };
    }

    public function sentColumn(): string
    {
        return match ($this) {
            self::ThreeDays => 'reminded_3_days_at',
            self::OneDay => 'reminded_24_hours_at',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::ThreeDays => '3 days',
            self::OneDay => '24 hours',
        };
    }
}
