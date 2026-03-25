<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Student;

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
        //Admin can do everything
        Gate::before(function (?User $user) {
            return $user?->isAdmin() ? true : null;
        });

        // User Management Gate
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());

        //Student Gates
        Gate::define('viewAny-student', fn (?User $user) => true);
        Gate::define('view-student', fn (?User $user, Student $student) => true);

        Gate::define('create-student', fn (User $user) => $user->isManager());
        Gate::define('update-student', fn (User $user) => $user->isManager());
        Gate::define('delete-student', fn (User $user) => $user->isAdmin());
    }
}
