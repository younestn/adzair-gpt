<?php

namespace App\Models;

use App\Enums\DomainVerificationMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'domain_id',
        'method',
        'verification_token',
        'status',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'method' => DomainVerificationMethod::class,
            'verified_at' => 'datetime',
        ];
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }
}
