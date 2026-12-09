<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Test tidak boleh memanggil layanan luar sungguhan lewat HTTP client Laravel.
        Http::preventStrayRequests();
    }
}
