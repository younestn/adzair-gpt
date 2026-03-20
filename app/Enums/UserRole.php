<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Advertiser = 'advertiser';
    case Publisher = 'publisher';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Advertiser => 'Advertiser',
            self::Publisher => 'Publisher',
        };
    }

    public static function values(): array
    {
        return array_map(static fn (self $role) => $role->value, self::cases());
    }
}
