<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Swipe;
use App\Observers\SwipeObserver;
use Illuminate\Support\Facades\Gate;
use App\Policies\MessagePolicy;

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
        // Register model observers
        Swipe::observe(SwipeObserver::class);

        // Message gates
        Gate::define('message.send', function ($user, $toUserId) {
            return (new MessagePolicy())->send($user, $toUserId);
        });

        Gate::define('message.view', function ($user, $matchId) {
            return (new MessagePolicy())->viewConversation($user, $matchId);
        });
    }
}
