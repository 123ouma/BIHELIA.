<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $connection = $app['config']->get('database.default');
        $database = $app['db']->connection()->getDatabaseName();
        if ($app->environment() !== 'testing' || $connection !== 'mysql' || $database !== 'bihelia_test') {
            throw new \RuntimeException('Tests interdits hors de la base MySQL bihelia_test.');
        }
        return $app;
    }
}
