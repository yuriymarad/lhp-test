<?php

namespace App\Values;

final readonly class Place
{
    public function __construct(
        public string $city,
        public string $country,
        public string $timezone,
        public Coordinates $coordinates,
    ) {}

    public function label(): string
    {
        return "{$this->city}, {$this->country}";
    }

    public function toArray(): array
    {
        return [
            'city' => $this->city,
            'country' => $this->country,
            'timezone' => $this->timezone,
            'label' => $this->label(),
            'latitude' => $this->coordinates->latitude,
            'longitude' => $this->coordinates->longitude,
        ];
    }
}
