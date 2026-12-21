<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Table and model
    |--------------------------------------------------------------------------
    |
    | The table the routes are stored in, and the Eloquent model for it. You
    | may extend the model, for example to add a relation to your pages.
    |
    */

    'table' => 'routes',

    'model' => Larapack\DbRoutes\Models\DbRoute::class,

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | Routes are read from the database once and then cached, so a normal
    | request doesn't query the table. The cache is cleared automatically when
    | a route is created, updated or deleted through the model. Run
    | `php artisan db-routes:clear` after changing the table another way.
    |
    | store: a store from config/cache.php, or null for the default store.
    |
    */

    'cache' => [
        'enabled' => env('DB_ROUTES_CACHE', true),
        'store' => env('DB_ROUTES_CACHE_STORE'),
        'key' => 'db-routes',
    ],

];
