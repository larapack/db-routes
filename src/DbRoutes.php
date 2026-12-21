<?php

namespace Larapack\DbRoutes;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Database\QueryException;
use Illuminate\Routing\Router;
use InvalidArgumentException;

class DbRoutes
{
    /**
     * The columns that describe a route.
     */
    const COLUMNS = ['method', 'uri', 'action', 'view', 'redirect', 'status', 'name', 'middleware', 'where', 'domain'];

    public function __construct(
        protected Router $router,
        protected CacheFactory $cache,
        protected Config $config,
    ) {
    }

    /**
     * Register every active route from the database.
     *
     * Call this in routes/web.php, where it should sit in the order of your routes.
     */
    public function routes(): void
    {
        foreach ($this->definitions() as $definition) {
            $this->register($definition);
        }
    }

    /**
     * Get the active route definitions, from the cache when possible.
     *
     * @return array<int, array<string, mixed>>
     */
    public function definitions(): array
    {
        if (! $this->config->get('db-routes.cache.enabled', true)) {
            return $this->load();
        }

        return $this->store()->rememberForever($this->cacheKey(), function () {
            return $this->load();
        });
    }

    /**
     * Clear the cached routes.
     */
    public function flush(): void
    {
        $this->store()->forget($this->cacheKey());
    }

    /**
     * Read the active routes from the database.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function load(): array
    {
        $model = $this->config->get('db-routes.model', Models\DbRoute::class);

        try {
            return $model::query()
                ->where('active', true)
                ->orderBy('sort')
                ->orderBy('id')
                ->get()
                ->map(function ($route) {
                    return $route->only(static::COLUMNS);
                })
                ->all();
        } catch (QueryException $e) {
            // The table doesn't exist yet, for example before migrating.
            return [];
        }
    }

    /**
     * Register a single route definition.
     *
     * @param array<string, mixed> $definition
     */
    protected function register(array $definition): void
    {
        $uri = $definition['uri'];
        $methods = $this->methods($definition['method'] ?? 'GET');

        if (! empty($definition['view'])) {
            // The same as Route::view(), but with the methods from the database.
            $route = $this->router->match($methods, $uri, '\\Illuminate\\Routing\\ViewController')
                ->setDefaults(['view' => $definition['view'], 'data' => [], 'status' => 200, 'headers' => []]);
        } elseif (! empty($definition['redirect'])) {
            $route = $this->router->redirect($uri, $definition['redirect'], $definition['status'] ?: 302);
        } elseif (! empty($definition['action'])) {
            $route = $this->router->match($methods, $uri, $definition['action']);
        } else {
            throw new InvalidArgumentException("Route [{$uri}] needs an action, a view or a redirect.");
        }

        if (! empty($definition['name'])) {
            $route->name($definition['name']);
        }

        if (! empty($definition['middleware'])) {
            $route->middleware($definition['middleware']);
        }

        if (! empty($definition['where'])) {
            $route->where($definition['where']);
        }

        if (! empty($definition['domain'])) {
            $route->domain($definition['domain']);
        }
    }

    /**
     * Turn "GET", "get|post" or "ANY" into a list of HTTP methods.
     *
     * @return array<int, string>
     */
    protected function methods(string $method): array
    {
        $methods = array_filter(array_map('trim', explode('|', strtoupper($method))));

        return in_array('ANY', $methods, true) ? Router::$verbs : array_values($methods);
    }

    protected function store()
    {
        return $this->cache->store($this->config->get('db-routes.cache.store'));
    }

    protected function cacheKey(): string
    {
        return $this->config->get('db-routes.cache.key', 'db-routes');
    }
}
