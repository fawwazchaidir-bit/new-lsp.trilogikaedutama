<?php

namespace App\Providers;

use App\Services\Payment\MidtransPaymentService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ensureRequiredSecrets();

        MidtransPaymentService::configure();

        Paginator::useBootstrapFive();
    }

    /**
     * Fail-fast di production: lebih baik deploy gagal terang-terangan daripada pembayaran
     * diam-diam rusak (Snap dan verifikasi notifikasi Midtrans memakai server key ini).
     */
    private function ensureRequiredSecrets(): void
    {
        if (! $this->app->isProduction()) {
            return;
        }

        throw_if(
            blank(config('midtrans.server_key')),
            RuntimeException::class,
            'Config midtrans.server_key wajib diisi di .env production (MIDTRANS_SERVER_KEY).'
        );
    }
}
