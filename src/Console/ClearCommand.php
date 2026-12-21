<?php

namespace Larapack\DbRoutes\Console;

use Illuminate\Console\Command;
use Larapack\DbRoutes\DbRoutes;

class ClearCommand extends Command
{
    protected $signature = 'db-routes:clear';

    protected $description = 'Clear the cached database routes';

    public function handle(DbRoutes $routes): int
    {
        $routes->flush();

        $this->components->info('Database routes cache cleared.');

        return self::SUCCESS;
    }
}
