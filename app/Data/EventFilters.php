<?php

namespace App\Data;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

final readonly class EventFilters
{
    public function __construct(
        public ?string $status = null,
        public ?string $from = null,
        public ?string $city = null,
        public bool $upcoming = false,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            status: self::cleanString($request->input('status')),
            from: self::cleanString($request->input('from')),
            city: self::cleanString($request->input('city')),
            upcoming: $request->boolean('upcoming'),
        );
    }

    public function fromTimestamp(): ?int
    {
        $parsed = $this->parseDate($this->from)?->startOfDay()->getTimestamp();

        if ($parsed === null && $this->upcoming) {
            return CarbonImmutable::now('UTC')->startOfDay()->getTimestamp();
        }

        return $parsed;
    }

    private function parseDate(?string $value): ?CarbonImmutable
    {
        if ($value === null) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $value, 'UTC') ?: null;
        } catch (\Throwable) {
            return null;
        }
    }

    private static function cleanString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
