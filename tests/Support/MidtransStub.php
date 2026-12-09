<?php

namespace Midtrans;

/**
 * Kait uji bawaan SDK Midtrans: bila kelas ini ada dan $stubHttp true, SDK tidak membuka
 * koneksi jaringan. SDK memakai curl langsung, jadi Http::fake() tidak menjangkaunya.
 */
class MT_Tests
{
    public static bool $stubHttp = true;

    public static string $stubHttpResponse = '{"status_code":"404"}';

    /** @var array<string, mixed>|null */
    public static ?array $lastHttpRequest = null;
}
