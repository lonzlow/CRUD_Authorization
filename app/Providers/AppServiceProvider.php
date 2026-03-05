<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Pet;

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
        Gate::before(function(User $user){
            if ($user->isAdmin()) return true;
        });

        // User Management Gate
        Gate::define('manage-users', function (User $user){
            return $user->isAdmin();
        });

        //Pet Gates
        Gate::define('viewAny-pet', function (User $user){
            return true; 
        });

        //This is a page for a specific pet
        Gate::define('view-pet', function (User $user, Pet $pet){
            return true; 
        });

        Gate::define('create-pet', function (User $user){
            return $user->isOwner();
        });

        Gate::define('update-pet', function (User $user, Pet $pet){
            return $user->isDoctor() || $pet->user_id === $user->id;
        });

        Gate::define('delete-pet', function (User $user, Pet $pet){
            return $pet->user_id === $user->id;
        });

        //this is for the pet list page, where you can see all pets, but only edit/delete your own pets
    }
}
