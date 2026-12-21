<?php

namespace Larapack\DbRoutes\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void routes()
 * @method static array definitions()
 * @method static void flush()
 *
 * @see \Larapack\DbRoutes\DbRoutes
 */
class DbRoutes extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Larapack\DbRoutes\DbRoutes::class;
    }
}
