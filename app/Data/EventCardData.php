<?php

namespace App\Data;

use App\Values\Place;
use Illuminate\Contracts\Support\Arrayable;

final readonly class EventCardData implements Arrayable
{
    public function __construct(
        public string $id,
        public string $type,
        public string $status,
        public ?int $createdTime,
        public ?float $latitude,
        public ?float $longitude,
        public ?array $user,
        public string $title,
        public string $description,
        public array $images,
        public ?Place $place,
        public ?int $startsAt,
        public ?int $endsAt,
        public ?string $startsAtLocal,
        public ?string $priceLabel,
        public int $attendeeCount,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'status' => $this->status,
            'created_time' => $this->createdTime,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'user' => $this->user,
            'title' => $this->title,
            'description' => $this->description,
            'images' => $this->images,
            'place' => $this->place?->toArray(),
            'starts_at' => $this->startsAt,
            'ends_at' => $this->endsAt,
            'starts_at_local' => $this->startsAtLocal,
            'price_label' => $this->priceLabel,
            'attendee_count' => $this->attendeeCount,
        ];
    }
}
