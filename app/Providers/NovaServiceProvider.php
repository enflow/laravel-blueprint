<?php

namespace App\Providers;

use App\Nova\Dashboards\Main;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Laravel\Nova\Dashboard;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use Laravel\Nova\Tool;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    protected function routes(): void
    {
        Nova::routes()
            // ->withAuthenticationRoutes()
            // ->withPasswordResetRoutes()
            ->register();
    }

    protected function gate(): void
    {
        Gate::define('viewNova', fn ($user) => Str::endsWith($user->email, '@enflow.nl'));
    }

    /**
     * @return Dashboard[]
     */
    protected function dashboards(): array
    {
        return [
            new Main,
        ];
    }

    /**
     * @return Tool[]
     */
    public function tools(): array
    {
        return [];
    }

    public function register(): void
    {
        //
    }
}
