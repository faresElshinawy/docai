<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait EnumHelper
{
    public static function toArray()
    {
        return array_combine(
            array_map(fn($e) => $e->value, self::cases()),
            array_map(fn($e) => $e->name, self::cases()),
        );
    }

    public static function toArrayWithFormattedKeys(): array
    {
        return array_combine(
            array_map(fn($case) => $case->value, self::cases()),
            array_map(fn($case) => $case->formatted(), self::cases()),
        );
    }

    public function formatted(): string
    {
        return Str::title(Str::replace('-', ' ', $this->value));
    }

    public static function random(): self
    {
        return self::cases()[array_rand(self::cases())];
    }
}
