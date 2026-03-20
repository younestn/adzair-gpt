<?php

namespace App\Repositories\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class UserManagementRepository
{
    public function paginateByRole(string $role, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->where('role', $role)
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query->where(function (Builder $nested) use ($search) {
                $nested->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findByRoleOrFail(string $role, int $id): User
    {
        return User::query()->where('role', $role)->findOrFail($id);
    }
}
