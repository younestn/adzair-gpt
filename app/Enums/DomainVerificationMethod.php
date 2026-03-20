<?php

namespace App\Enums;

enum DomainVerificationMethod: string
{
    case Dns = 'dns';
    case Meta = 'meta';

    public static function options(): array
    {
        return array_column(self::cases(), 'value');
    }
}
