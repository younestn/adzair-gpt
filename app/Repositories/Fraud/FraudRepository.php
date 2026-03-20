<?php

namespace App\Repositories\Fraud;

use App\Models\Click;
use App\Models\FraudLog;
use App\Models\Impression;
use App\Models\IpBlacklist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FraudRepository
{
    public function isBlacklisted(string $ip): bool
    {
        return IpBlacklist::query()
            ->where('ip_address', $ip)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    public function recentClicksByIp(string $ip, int $minutes = 5): int
    {
        return Click::query()
            ->where('ip_address', $ip)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    public function recentImpressionsByIp(string $ip, int $minutes = 5): int
    {
        return Impression::query()
            ->where('ip_address', $ip)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    public function log(array $attributes): FraudLog
    {
        return FraudLog::query()->create($attributes);
    }

    public function logs(int $perPage = 20): LengthAwarePaginator
    {
        return FraudLog::query()->with(['user', 'campaign'])->latest('id')->paginate($perPage);
    }

    public function blacklist(int $perPage = 20): LengthAwarePaginator
    {
        return IpBlacklist::query()->latest('id')->paginate($perPage);
    }

    public function blacklistIp(array $attributes): IpBlacklist
    {
        return IpBlacklist::query()->updateOrCreate(
            ['ip_address' => $attributes['ip_address']],
            ['reason' => $attributes['reason'] ?? null, 'expires_at' => $attributes['expires_at'] ?? null]
        );
    }
}
