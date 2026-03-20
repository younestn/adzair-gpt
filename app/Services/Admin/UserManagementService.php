<?php

namespace App\Services\Admin;

use App\Repositories\Admin\UserManagementRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserManagementService
{
    public function __construct(private readonly UserManagementRepository $userRepository)
    {
    }

    public function advertisers(array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->paginateByRole('advertiser', $filters);
    }

    public function publishers(array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->paginateByRole('publisher', $filters);
    }

    public function updateStatus(string $role, int $userId, array $data)
    {
        return DB::transaction(function () use ($role, $userId, $data) {
            $user = $this->userRepository->findByRoleOrFail($role, $userId);
            $user->forceFill([
                'status' => $data['status'],
                'is_banned' => $data['status'] === 'banned',
            ])->save();

            return $user;
        });
    }
}
