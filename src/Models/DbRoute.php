<?php

namespace Larapack\DbRoutes\Models;

use Illuminate\Database\Eloquent\Model;
use Larapack\DbRoutes\DbRoutes;

/**
 * @property int         $id
 * @property string      $method
 * @property string      $uri
 * @property string|null $action
 * @property string|null $view
 * @property string|null $redirect
 * @property int|null    $status
 * @property string|null $name
 * @property array|null  $middleware
 * @property array|null  $where
 * @property string|null $domain
 * @property bool        $active
 * @property int         $sort
 */
class DbRoute extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'middleware' => 'array',
        'where' => 'array',
        'active' => 'boolean',
        'status' => 'integer',
        'sort' => 'integer',
    ];

    public function getTable()
    {
        return config('db-routes.table', parent::getTable());
    }

    protected static function booted()
    {
        $flush = function () {
            app(DbRoutes::class)->flush();
        };

        static::saved($flush);
        static::deleted($flush);
    }
}
