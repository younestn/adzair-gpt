<?php

namespace App\Enums;

enum AdType: string
{
    case Banner = 'banner';
    case Native = 'native';
    case Interstitial = 'interstitial';
    case Popup = 'popup';
    case Popunder = 'popunder';
    case Push = 'push_notification';
    case InPagePush = 'in_page_push';

    public static function options(): array
    {
        return array_column(self::cases(), 'value');
    }
}
