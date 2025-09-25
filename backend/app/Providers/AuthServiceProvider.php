<?php

namespace App\Providers;

use App\Models\{FoodDonation, User};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('update-donation', function (User $user, FoodDonation $donation) {
            return $user->id === $donation->donor_id || $user->role === User::ROLE_ADMIN;
        });

        Gate::define('delete-donation', function (User $user, FoodDonation $donation) {
            return $user->id === $donation->donor_id || $user->role === User::ROLE_ADMIN;
        });
    }
}
