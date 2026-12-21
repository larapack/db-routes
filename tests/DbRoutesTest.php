<?php

namespace Larapack\DbRoutes\Tests;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Larapack\DbRoutes\DbRoutes;
use Larapack\DbRoutes\Facades\DbRoutes as DbRoutesFacade;
use Larapack\DbRoutes\Models\DbRoute;

require_once __DIR__.'/Fixtures.php';

class DbRoutesTest extends TestCase
{
    public function testAControllerActionRoute()
    {
        DbRoute::create(['uri' => 'pages/{slug}', 'action' => PageController::class.'@show']);

        $this->registerDbRoutes();

        $this->get('/pages/about')->assertOk()->assertSee('page:about');
    }

    public function testAnInvokableControllerRoute()
    {
        DbRoute::create(['uri' => 'invoke', 'action' => InvokableController::class]);

        $this->registerDbRoutes();

        $this->get('/invoke')->assertSee('invoked');
    }

    public function testAViewRoute()
    {
        DbRoute::create(['uri' => 'welcome', 'view' => 'welcome']);

        $this->registerDbRoutes();

        $this->get('/welcome')->assertOk()->assertSee('Hello from a view');
    }

    public function testARedirectRoute()
    {
        DbRoute::create(['uri' => 'old', 'redirect' => '/new', 'status' => 301]);
        DbRoute::create(['uri' => 'older', 'redirect' => '/new']);

        $this->registerDbRoutes();

        $this->get('/old')->assertStatus(301)->assertRedirect('/new');
        $this->get('/older')->assertStatus(302)->assertRedirect('/new');
    }

    public function testMethods()
    {
        DbRoute::create(['method' => 'POST', 'uri' => 'only-post', 'action' => PageController::class.'@store']);
        DbRoute::create(['method' => 'get|post', 'uri' => 'both', 'action' => PageController::class.'@store']);
        DbRoute::create(['method' => 'ANY', 'uri' => 'any', 'action' => PageController::class.'@store']);

        $this->registerDbRoutes();

        $this->post('/only-post')->assertSee('stored');
        $this->get('/only-post')->assertStatus(405);
        $this->get('/both')->assertSee('stored');
        $this->post('/both')->assertSee('stored');
        $this->delete('/any')->assertSee('stored');
    }

    public function testNameMiddlewareAndConstraints()
    {
        $this->app['router']->aliasMiddleware('add-header', AddHeader::class);

        DbRoute::create([
            'uri' => 'posts/{slug}',
            'action' => PageController::class.'@show',
            'name' => 'posts.show',
            'middleware' => ['add-header'],
            'where' => ['slug' => '[a-z]+'],
        ]);

        $this->registerDbRoutes();

        $this->assertSame('http://localhost/posts/hello', route('posts.show', 'hello'));
        $this->get('/posts/hello')->assertSee('page:hello')->assertHeader('X-Db-Routes', 'yes');
        $this->get('/posts/123')->assertNotFound();
    }

    public function testInactiveRoutesAreNotRegistered()
    {
        DbRoute::create(['uri' => 'hidden', 'action' => InvokableController::class, 'active' => false]);

        $this->registerDbRoutes();

        $this->get('/hidden')->assertNotFound();
    }

    public function testRoutesAreRegisteredInSortOrder()
    {
        DbRoute::create(['uri' => 'pages/{slug}', 'action' => PageController::class.'@show', 'sort' => 10]);
        DbRoute::create(['uri' => 'pages/special', 'action' => InvokableController::class, 'sort' => 1]);

        $this->registerDbRoutes();

        $this->get('/pages/special')->assertSee('invoked');
    }

    public function testRoutesAreCachedAfterTheFirstLoad()
    {
        DbRoute::create(['uri' => 'cached', 'action' => InvokableController::class]);

        $routes = $this->app->make(DbRoutes::class);
        $routes->definitions();

        DB::enableQueryLog();
        $routes->definitions();

        $this->assertCount(0, DB::getQueryLog());
    }

    public function testSavingOrDeletingARouteClearsTheCache()
    {
        $routes = $this->app->make(DbRoutes::class);

        $route = DbRoute::create(['uri' => 'first', 'action' => InvokableController::class]);
        $this->assertCount(1, $routes->definitions());

        DbRoute::create(['uri' => 'second', 'action' => InvokableController::class]);
        $this->assertCount(2, $routes->definitions());

        $route->delete();
        $this->assertSame(['second'], array_column($routes->definitions(), 'uri'));
    }

    public function testTheCacheCanBeTurnedOff()
    {
        $this->app['config']->set('db-routes.cache.enabled', false);
        $routes = $this->app->make(DbRoutes::class);

        DbRoute::create(['uri' => 'first', 'action' => InvokableController::class]);
        $routes->definitions();
        DB::table('routes')->insert(['uri' => 'raw', 'action' => InvokableController::class]);

        $this->assertCount(2, $routes->definitions());
    }

    public function testTheClearCommandClearsTheCache()
    {
        $routes = $this->app->make(DbRoutes::class);
        $routes->definitions();

        DB::table('routes')->insert(['uri' => 'raw', 'action' => InvokableController::class]);
        $this->assertCount(0, $routes->definitions());

        $this->artisan('db-routes:clear')->assertExitCode(0);

        $this->assertCount(1, $routes->definitions());
    }

    public function testAMissingTableRegistersNothing()
    {
        Schema::drop('routes');

        $this->assertSame([], $this->app->make(DbRoutes::class)->definitions());
    }

    public function testTheFacade()
    {
        DbRoute::create(['uri' => 'facade', 'action' => InvokableController::class]);

        DbRoutesFacade::routes();

        $this->get('/facade')->assertSee('invoked');
    }
}
