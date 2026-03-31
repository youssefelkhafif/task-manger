<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\User;
// use Illuminate\Auth\Access\Gate;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('can_delete', function (User $user, Task $task) {
            return $user->roles === 'manager' && $user->id === $task->created_by;
        });

        Gate::define('can_edit' , function (User $user , Task $task){
            return $user->roles ==='manager' && $user->id === $task->created_by;
        });
    }
}
