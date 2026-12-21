<?php

namespace Larapack\DbRoutes;

use Illuminate\Support\ServiceProvider;

class DbRoutesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/db-routes.php', 'db-routes');

        $this->app->singleton(DbRoutes::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/db-routes.php' => config_path('db-routes.php'),
            ], 'db-routes-config');

            $this->publishes([
                __DIR__.'/../database/migrations/create_db_routes_table.php' => database_path('migrations/'.date('Y_m_d_His').'_create_db_routes_table.php'),
            ], 'db-routes-migrations');

            $this->commands([Console\ClearCommand::class]);
        }
    }
}
