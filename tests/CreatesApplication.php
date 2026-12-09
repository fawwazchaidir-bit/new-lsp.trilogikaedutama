<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use RuntimeException;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $this->guardTestDatabase($app);

        return $app;
    }

    /**
     * RefreshDatabase mengosongkan database yang aktif. phpunit.xml saja tidak cukup: bila config
     * sudah di-cache (misalnya di server), nilai env test diabaikan. Hentikan sebelum ada query.
     */
    private function guardTestDatabase(Application $app): void
    {
        $connection = $app['config']->get('database.default');
        $settings = $app['config']->get("database.connections.{$connection}", []);

        $aman = $connection === 'sqlite'
            && ($settings['database'] ?? null) === ':memory:'
            && empty($settings['url']);

        if (! $aman) {
            throw new RuntimeException(
                'Test dihentikan: database aktif bukan SQLite di memori. Jalankan "php artisan config:clear" '
                .'dan pastikan memakai phpunit.xml dari repository. Jangan pernah menjalankan test di server.'
            );
        }
    }
}
