<?php

namespace App\Core\Events;

use App\Core\Geo\CityDirectory;
use App\Data\EventCardData;
use App\Models\Event;
use App\Values\Coordinates;
use App\Values\Place;
use Carbon\CarbonImmutable;

class EventCardPresenter
{
    public function __construct(
        private CityDirectory $cities,
        private EventImageResolver $images,
    ) {}

    public function present(Event $event): EventCardData
    {
        $payload = $event->payload ?? [];

        $place = $this->resolvePlace($event);
        $startsAt = $this->timestamp($payload['schedule']['starts_at'] ?? null) ?? $event->created_time;
        $endsAt = $this->timestamp($payload['schedule']['ends_at'] ?? null);

        return new EventCardData(
            id: $event->id,
            type: $event->type,
            status: $event->status,
            createdTime: $event->created_time !== null ? (int) $event->created_time : null,
            latitude: $event->latitude,
            longitude: $event->longitude,
            user: $event->relationLoaded('user') && $event->user
                ? ['id' => $event->user->id, 'name' => $event->user->name]
                : null,
            title: (string) ($payload['name'] ?? 'Untitled event'),
            description: (string) ($payload['description'] ?? ''),
            images: $this->images->imagesFor($event),
            place: $place,
            startsAt: $startsAt !== null ? (int) $startsAt : null,
            endsAt: $endsAt,
            startsAtLocal: $this->formatLocal($startsAt, $place?->timezone),
            priceLabel: $this->formatPrice($payload['pricing'] ?? null),
            attendeeCount: (int) ($event->attendances_count ?? 0),
        );
    }

    private function resolvePlace(Event $event): ?Place
    {
        if ($event->latitude === null || $event->longitude === null) {
            return null;
        }

        return $this->cities->nearest(new Coordinates($event->latitude, $event->longitude));
    }

    private function timestamp(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private function formatLocal(?int $timestamp, ?string $timezone): ?string
    {
        if ($timestamp === null) {
            return null;
        }

        return CarbonImmutable::createFromTimestamp($timestamp, $timezone ?? 'UTC')
            ->format('D, j M Y · g:i A T');
    }

    private function formatPrice(?array $pricing): ?string
    {
        if ($pricing === null || ! isset($pricing['min_price']) || ! is_numeric($pricing['min_price'])) {
            return null;
        }

        $amount = (float) $pricing['min_price'];

        if ($amount <= 0.0) {
            return 'Free';
        }

        $currency = $pricing['currency'] ?? 'USD';

        return $currency === 'USD'
            ? 'From $'.number_format($amount, 2)
            : 'From '.number_format($amount, 2)." {$currency}";
    }
}
