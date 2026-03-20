<?php

namespace App\Enums;

enum CampaignStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Active = 'active';
    case Paused = 'paused';
    case Completed = 'completed';
    case Rejected = 'rejected';

    public static function manageable(): array
    {
        return [
            self::Draft->value,
            self::PendingReview->value,
            self::Active->value,
            self::Paused->value,
        ];
    }
}
