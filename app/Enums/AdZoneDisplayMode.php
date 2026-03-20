<?php

namespace App\Enums;

enum AdZoneDisplayMode: string
{
    case Standard = 'standard';
    case StickyTop = 'sticky_top';
    case StickyBottom = 'sticky_bottom';
    case FullPage = 'full_page';
    case PopIn = 'pop_in';

    public static function options(): array
    {
        return array_column(self::cases(), 'value');
    }
}
