<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'stat_date',
        'campaign_id',
        'ad_zone_id',
        'domain_id',
        'impressions_count',
        'clicks_count',
        'spend',
        'revenue',
    ];

    protected function casts(): array
    {
        return [
            'stat_date' => 'date',
            'spend' => 'decimal:4',
            'revenue' => 'decimal:4',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }
}
