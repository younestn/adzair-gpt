<?php

namespace App\Models;

use App\Enums\AdType;
use App\Enums\BidModel;
use App\Enums\CampaignStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'ad_type',
        'bid_model',
        'bid_amount',
        'total_budget',
        'daily_budget',
        'frequency_cap',
        'starts_at',
        'ends_at',
        'requires_review',
    ];

    protected function casts(): array
    {
        return [
            'status' => CampaignStatus::class,
            'ad_type' => AdType::class,
            'bid_model' => BidModel::class,
            'bid_amount' => 'decimal:4',
            'total_budget' => 'decimal:4',
            'daily_budget' => 'decimal:4',
            'requires_review' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function advertiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creatives(): HasMany
    {
        return $this->hasMany(AdCreative::class);
    }

    public function budgetSnapshots(): HasMany
    {
        return $this->hasMany(CampaignBudget::class);
    }
}
