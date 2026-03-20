<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'budget_date',
        'allocated_budget',
        'spent_budget',
        'impressions_count',
        'clicks_count',
    ];

    protected function casts(): array
    {
        return [
            'budget_date' => 'date',
            'allocated_budget' => 'decimal:4',
            'spent_budget' => 'decimal:4',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
