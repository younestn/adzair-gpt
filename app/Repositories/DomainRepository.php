<?php

namespace App\Repositories;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DomainRepository
{
    public function paginateForPublisher(User $publisher, int $perPage = 12): LengthAwarePaginator
    {
        return Domain::query()
            ->where('user_id', $publisher->id)
            ->with('verifications')
            ->latest('id')
            ->paginate($perPage);
    }

    public function findOwnedByPublisher(User $publisher, int $domainId): Domain
    {
        return Domain::query()
            ->where('user_id', $publisher->id)
            ->findOrFail($domainId);
    }
}
