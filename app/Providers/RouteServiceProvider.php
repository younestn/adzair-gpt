<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public static function dashboardFor(User $user): string
    {
        return match ($user->role) {
            UserRole::Admin => '/admin/dashboard',
            UserRole::Advertiser => '/advertiser/dashboard',
            UserRole::Publisher => '/publisher/dashboard',
        };
    }
}
