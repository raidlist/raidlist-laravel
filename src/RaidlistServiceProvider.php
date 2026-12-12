<?php

declare(strict_types=1);

namespace Raidlist;

use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Raidlist\Http\PingbackController;
use Raidlist\Http\TicketController;
use Raidlist\Http\VoteController;
use Raidlist\View\Vote;

final class RaidlistServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/raidlist.php', 'raidlist');

        $this->app->singleton(Client::class, fn ($app): Client => new Client(
            $app->make(Factory::class),
            (string) config('raidlist.server'),
            (string) config('raidlist.secret'),
            config('raidlist.key') === null ? null : (string) config('raidlist.key'),
            (string) config('raidlist.base', 'https://api.raidlist.eu'),
        ));
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/raidlist.php' => config_path('raidlist.php')], 'raidlist-config');
        Blade::component('raidlist-vote', Vote::class);

        // Outside the web group: no session, no CSRF. The signature is the authentication.
        if (! $this->app->routesAreCached()) {
            Route::post((string) config('raidlist.pingback_path', 'raidlist/pingback'), PingbackController::class)->name('raidlist.pingback');
            Route::get((string) config('raidlist.ticket_path', 'raidlist/ticket'), TicketController::class)->middleware('web')->name('raidlist.ticket');
            Route::get((string) config('raidlist.vote_path', 'raidlist/vote'), VoteController::class)->middleware('web')->name('raidlist.vote');
        }
    }
}
