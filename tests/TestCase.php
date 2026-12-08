<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Midtrans\MT_Tests;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Test tidak boleh memanggil layanan luar sungguhan: HTTP client Laravel ...
        Http::preventStrayRequests();

        // ... maupun SDK Midtrans (bawaan: transaksi tidak ditemukan).
        require_once __DIR__.'/Support/MidtransStub.php';
        MT_Tests::$stubHttp = true;
        MT_Tests::$stubHttpResponse = '{"status_code":"404"}';
        MT_Tests::$lastHttpRequest = null;
    }
}
