<?php

namespace App\Providers;

use App\Models\Donation;
use App\Models\User;
use App\Observers\DonationObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Make {{ $items->links() }} render Bootstrap 5 pagination.
        Paginator::useBootstrapFive();

        // Donation saved/deleted -> certificate issued/revoked and donor badges refreshed.
        Donation::observe(DonationObserver::class);

        // Role rules in one place. Staff may add and edit; only administrators may do the three things below.
        // Use them with  @can('delete-records')  in Blade and  Gate::authorize('delete-records')  in controllers.
        Gate::define('delete-records', fn (User $user) => $user->isAdministrator());
        Gate::define('manage-users', fn (User $user) => $user->isAdministrator());
        Gate::define('manage-donor-accounts', fn (User $user) => $user->isAdministrator());
        Gate::define('manage-rewards', fn (User $user) => $user->isAdministrator());
        Gate::define('revoke-certificates', fn (User $user) => $user->isAdministrator());
        Gate::define('view-activity-log', fn (User $user) => $user->isAdministrator());
    }
}
