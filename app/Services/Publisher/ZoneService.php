<?php

namespace App\Services\Publisher;

use App\Models\AdZone;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ZoneService
{
    public function paginated(User $publisher, int $perPage = 12): LengthAwarePaginator
    {
        return AdZone::query()
            ->where('user_id', $publisher->id)
            ->with('domain')
            ->latest('id')
            ->paginate($perPage);
    }

    public function create(User $publisher, array $data): AdZone
    {
        return DB::transaction(function () use ($publisher, $data) {
            return AdZone::query()->create([
                'user_id' => $publisher->id,
                'domain_id' => $data['domain_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(6)),
                'ad_type' => $data['ad_type'],
                'display_mode' => $data['display_mode'],
                'width' => $data['width'] ?? null,
                'height' => $data['height'] ?? null,
                'allowed_formats' => $data['allowed_formats'] ?? [],
                'blocked_categories' => $data['blocked_categories'] ?? [],
                'is_active' => true,
            ]);
        });
    }
}
