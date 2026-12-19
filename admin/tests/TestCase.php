<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // Guard against config:cache pointing tests at the real database:
        // cached config ignores phpunit.xml, so RefreshDatabase would run
        // migrate:fresh on the local DB instead of sqlite :memory:.
        $cachedConfigPath = __DIR__.'/../bootstrap/cache/config.php';

        if (file_exists($cachedConfigPath)) {
            $cached = require $cachedConfigPath;
            $default = $cached['database']['default'] ?? null;
            $database = $cached['database']['connections'][$default]['database'] ?? null;

            if ($database !== ':memory:') {
                throw new RuntimeException(
                    "Config cacheada aponta para o banco real ({$database}). Rode `php artisan config:clear` antes dos testes."
                );
            }
        }

        parent::setUp();
    }
}
