<?php

namespace App\Models;

use App\Enums\AdType;
use App\Enums\AdZoneDisplayMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'domain_id',
        'name',
        'slug',
        'ad_type',
        'display_mode',
        'width',
        'height',
        'allowed_formats',
        'blocked_categories',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ad_type' => AdType::class,
            'display_mode' => AdZoneDisplayMode::class,
            'allowed_formats' => 'array',
            'blocked_categories' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function embedCode(): string
    {
        return sprintf('<script async src="/serve.js?zone=%s"></script>', $this->slug);
    }
}
