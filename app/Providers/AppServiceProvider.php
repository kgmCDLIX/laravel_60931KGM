<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Listing;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('edit-listing', function(User $user, Listing $listing) {
            return $listing->user_id == $user->id; // потом добавить OR $user->is_admin
        });

        Gate::define('delete-listing', function(User $user, Listing $listing) {
            return $listing->user_id == $user->id; // потом добавить OR $user->is_admin
        });
    }
}
