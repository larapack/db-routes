<?php

namespace Larapack\DbRoutes\Tests;

use Larapack\DbRoutes\DbRoutes;
use Larapack\DbRoutes\DbRoutesServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [DbRoutesServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('view.paths', [__DIR__.'/views']);
    }

    protected function defineDatabaseMigrations()
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    /**
     * Register the database routes, as calling DbRoutes::routes() in routes/web.php would.
     */
    protected function registerDbRoutes(): void
    {
        $this->app->make(DbRoutes::class)->routes();

        $this->app['router']->getRoutes()->refreshNameLookups();
        $this->app['router']->getRoutes()->refreshActionLookups();
    }
}
