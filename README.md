# DB Routes

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/db-routes.svg?style=flat-square)](https://packagist.org/packages/larapack/db-routes)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/db-routes.svg?style=flat-square)](https://packagist.org/packages/larapack/db-routes)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/db-routes/php.svg?style=flat-square)](https://packagist.org/packages/larapack/db-routes)
[![Laravel](https://img.shields.io/badge/laravel-11%20%E2%80%93%2013-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/db-routes/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/db-routes/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/db-routes.svg?style=flat-square)](LICENSE)

Define Laravel routes **in the database**: controller actions, views and redirects, each with its own name, middleware and constraints. It's handy for CMS pages, marketing landing pages and redirects your team manages without a deploy.

Routes are cached, so normal requests don't query the database.

## Installation

```bash
composer require larapack/db-routes

php artisan vendor:publish --tag=db-routes-migrations
php artisan migrate
```

Optionally publish the config file:

```bash
php artisan vendor:publish --tag=db-routes-config
```

Then register the database routes in `routes/web.php`, wherever they belong in your route order:

```php
use Larapack\DbRoutes\Facades\DbRoutes;

Route::get('/', HomeController::class);

DbRoutes::routes();
```

Routes in `routes/web.php` get the `web` middleware group automatically, database routes included.

## Adding routes

Use the `DbRoute` model, or insert rows any way you like:

```php
use Larapack\DbRoutes\Models\DbRoute;

// A controller action
DbRoute::create([
    'uri' => 'pages/{slug}',
    'action' => 'App\Http\Controllers\PageController@show',
    'name' => 'pages.show',
    'where' => ['slug' => '[a-z0-9-]+'],
]);

// An invokable controller, POST only, behind auth
DbRoute::create([
    'method' => 'POST',
    'uri' => 'newsletter',
    'action' => 'App\Http\Controllers\SubscribeController',
    'middleware' => ['auth'],
]);

// A view
DbRoute::create(['uri' => 'about-us', 'view' => 'pages.about']);

// A permanent redirect
DbRoute::create(['uri' => 'old-pricing', 'redirect' => '/pricing', 'status' => 301]);
```

### Columns

| Column | Example | Notes |
|---|---|---|
| `method` | `GET`, `POST`, `GET\|POST`, `ANY` | Defaults to `GET`. |
| `uri` | `pages/{slug}` | Any URI Laravel accepts, with parameters. |
| `action` | `App\Http\Controllers\PageController@show` | `Class@method` or an invokable class. |
| `view` | `pages.about` | Render a view instead of an action. |
| `redirect` | `/pricing` | Redirect instead of an action. |
| `status` | `301` | Redirect status. Defaults to `302`. |
| `name` | `pages.show` | Use it with `route()`. |
| `middleware` | `["auth", "verified"]` | JSON array. |
| `where` | `{"slug": "[a-z0-9-]+"}` | JSON object of parameter constraints. |
| `domain` | `{account}.example.com` | Optional domain routing. |
| `active` | `true` | Inactive routes are skipped. |
| `sort` | `0` | Lower numbers register first; ties go by `id`. |

Each route needs one of `action`, `view` or `redirect`.

## Caching

The routes are read from the database once and then cached forever. The cache is cleared automatically whenever a route is created, updated or deleted through the `DbRoute` model.

If you change the table another way (raw queries, a database tool), clear the cache yourself:

```bash
php artisan db-routes:clear
```

In `config/db-routes.php` you can turn caching off, choose a cache store or change the cache key.

When you use `php artisan route:cache`, database routes are included in the route cache like any other route. Run `route:cache` again after changing them.

## Custom table or model

Set `table` and `model` in `config/db-routes.php`. A custom model should extend `Larapack\DbRoutes\Models\DbRoute`, for example to add a relation to your pages.

## Compatibility

| larapack/db-routes | Laravel | PHP |
|---|---|---|
| 1.x | 11 – 13 | 8.2 – 8.5 |

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
