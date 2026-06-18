<?php

namespace App\Data;

use Illuminate\Http\Request;

final readonly class RegisterAttendanceData
{
    public function __construct(
        public string $name,
        public string $email,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: trim((string) $request->input('name')),
            email: trim((string) $request->input('email')),
        );
    }
}
