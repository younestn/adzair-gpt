<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Impression extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'ad_creative_id',
        'ad_zone_id',
        'domain_id',
        'ip_address',
        'country_code',
        'device_type',
        'os_name',
        'browser_name',
        'user_agent',
        'is_suspicious',
    ];

    protected function casts(): array
    {
        return [
            'is_suspicious' => 'boolean',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creative(): BelongsTo
    {
        return $this->belongsTo(AdCreative::class, 'ad_creative_id');
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(AdZone::class, 'ad_zone_id');
    }
}
