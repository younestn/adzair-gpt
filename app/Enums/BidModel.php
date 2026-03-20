<?php

namespace App\Enums;

enum BidModel: string
{
    case CPC = 'cpc';
    case CPM = 'cpm';

    public static function options(): array
    {
        return array_column(self::cases(), 'value');
    }
}
