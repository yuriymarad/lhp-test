<?php

namespace App\Core\Events;

use App\Models\Event;

class EventImageResolver
{
    private const VARIANTS_PER_TYPE = 3;

    public const IMAGES_PER_EVENT = 2;

    private const KNOWN_TYPES = [
        'concert', 'conference', 'meetup', 'workshop',
        'festival', 'sports', 'networking', 'exhibition',
    ];

    public function imagesFor(Event $event): array
    {
        $type = in_array($event->type, self::KNOWN_TYPES, true) ? $event->type : 'default';
        $seed = crc32((string) $event->id);

        $images = [];
        for ($i = 0; $i < self::IMAGES_PER_EVENT; $i++) {
            $variant = ($seed + $i) % self::VARIANTS_PER_TYPE;
            $images[] = "/images/events/{$type}-{$variant}.svg";
        }

        return $images;
    }
}
