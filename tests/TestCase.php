<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Feature tests render Blade views that use @vite. Skip the Vite manifest
        // so tests don't depend on "npm run build" or "npm run dev" being run first.
        $this->withoutVite();
    }
}
