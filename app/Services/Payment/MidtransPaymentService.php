<?php

namespace App\Services\Payment;

use App\Models\PesanProgram;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

/**
 * Satu-satunya pintu untuk menentukan status pembayaran pesanan.
 *
 * Prinsip: status LUNAS hanya boleh berasal dari data yang diambil langsung dari API
 * Midtrans (server-to-server), tidak pernah dari browser atau dari isi payload webhook
 * mentah. Aman dipanggil berkali-kali (idempoten) oleh webhook, callback browser, maupun
 * perintah terjadwal.
 *
 * Disalin dari web utama dan disesuaikan: LSP tidak punya biaya admin, promo, atau pesanan gratis.
 */
class MidtransPaymentService
{
    /** Pesanan baru dibuat, belum punya token Snap. */
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESS_FULL = 'process_full';

    public const STATUS_PROCESS_DP = 'process_dp';

    public const STATUS_PAID_FULL = 'paid_full';

    public const STATUS_PAID_DP = 'paid_dp';

    public const STATUS_CANCELED = 'canceled';

    /** Nilai yang boleh dipasang admin. */
    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESS_FULL,
        self::STATUS_PROCESS_DP,
        self::STATUS_PAID_FULL,
        self::STATUS_PAID_DP,
        self::STATUS_CANCELED,
    ];

    /** Status pesanan yang masih menunggu pembayaran. */
    public const PENDING_STATUSES = [self::STATUS_PROCESS_FULL, self::STATUS_PROCESS_DP];

    /** Status pesanan yang sudah lunas (termasuk nilai lama 'dp'/'full'). */
    public const PAID_STATUSES = [self::STATUS_PAID_FULL, self::STATUS_PAID_DP, 'dp', 'full'];

    /**
     * Status Midtrans yang mengakhiri transaksi tanpa pembayaran. 'deny' sengaja tidak termasuk:
     * peserta masih bisa mencoba lagi dengan order yang sama; bila tidak, Midtrans mengirim 'expire'.
     */
    private const MIDTRANS_FAILED = ['cancel', 'expire', 'failure'];

    public const RESULT_PAID = 'paid';

    public const RESULT_ALREADY_PAID = 'already_paid';

    public const RESULT_PENDING = 'pending';

    public const RESULT_CANCELED = 'canceled';

    public const RESULT_NOT_FOUND = 'not_found';

    public const RESULT_AMOUNT_MISMATCH = 'amount_mismatch';

    public const RESULT_NEEDS_REVIEW = 'needs_review';

    public const RESULT_ERROR = 'error';

    /** Set konfigurasi global SDK Midtrans. Dipanggil di AppServiceProvider::boot(). */
    public static function configure(): void
    {
        MidtransConfig::$serverKey = (string) config('midtrans.server_key');
        MidtransConfig::$clientKey = (string) config('midtrans.client_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production');
        MidtransConfig::$isSanitized = (bool) config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = (bool) config('midtrans.is_3ds');
    }

    /**
     * Buat token Snap. Bila $notificationUrl diisi, notifikasi transaksi ini dikirim ke sana.
     *
     * @throws \Exception bila Midtrans menolak atau tidak bisa dihubungi
     */
    public function createSnapToken(array $params, ?string $notificationUrl = null): string
    {
        MidtransConfig::$overrideNotifUrl = $notificationUrl;

        try {
            return Snap::getSnapToken($params);
        } finally {
            // SDK menumpuk header di properti statis; bersihkan supaya tidak terbawa ke permintaan lain.
            MidtransConfig::$overrideNotifUrl = null;
            MidtransConfig::$curlOptions = [];
        }
    }

    /**
     * Verifikasi signature_key notifikasi Midtrans.
     * signature = SHA512(order_id + status_code + gross_amount + server_key)
     */
    public function isValidSignature(array $payload): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        $bagian = [
            $payload['order_id'] ?? null,
            $payload['status_code'] ?? null,
            $payload['gross_amount'] ?? null,
            $payload['signature_key'] ?? null,
        ];

        if ($serverKey === '' || count(array_filter($bagian, 'is_string')) !== count($bagian)) {
            return false;
        }

        [$orderId, $statusCode, $grossAmount, $signature] = $bagian;

        return hash_equals(hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey), $signature);
    }

    /**
     * Ambil status transaksi langsung dari API Midtrans. Mengembalikan null bila transaksi
     * belum ada di Midtrans (404), yaitu saat peserta belum memilih metode bayar di Snap.
     *
     * @throws \Throwable untuk error jaringan/otentikasi (agar bisa dicoba lagi)
     */
    public function fetchStatus(string $orderId): ?object
    {
        try {
            $response = MidtransTransaction::status($orderId);
        } catch (\Throwable $e) {
            if ((int) $e->getCode() === 404) {
                return null;
            }

            throw $e;
        }

        return is_array($response) ? (object) $response : $response;
    }

    /** Cek status ke Midtrans lalu terapkan ke pesanan. */
    public function sync(PesanProgram $order): string
    {
        if (empty($order->order_id)) {
            return self::RESULT_NOT_FOUND;
        }

        try {
            $transaction = $this->fetchStatus($order->order_id);
        } catch (\Throwable $e) {
            Log::warning('Midtrans sync gagal menghubungi API', [
                'order_id' => $order->order_id,
                'code' => $e->getCode(),
            ]);

            return self::RESULT_ERROR;
        }

        return $this->apply($order, $transaction);
    }

    /** Terapkan status transaksi Midtrans ke pesanan secara atomik dan idempoten. */
    private function apply(PesanProgram $order, ?object $transaction): string
    {
        return DB::transaction(function () use ($order, $transaction) {
            /** @var PesanProgram $locked */
            $locked = PesanProgram::withTrashed()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            $locked->payment_synced_at = now();

            if ($transaction === null) {
                $locked->save();

                return self::RESULT_NOT_FOUND;
            }

            $trxStatus = (string) ($transaction->transaction_status ?? '');
            $fraudStatus = (string) ($transaction->fraud_status ?? 'accept');
            $locked->midtrans_status = $trxStatus;

            if (! empty($transaction->payment_type)) {
                $locked->payment_type = (string) $transaction->payment_type;
            }

            $isPaid = $trxStatus === 'settlement'
                || ($trxStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $result = $this->markPaid($locked, $transaction);
            } elseif (in_array($trxStatus, self::MIDTRANS_FAILED, true)) {
                $result = $this->markFailed($locked);
            } else {
                // pending, deny, capture+challenge, authorize, refund, chargeback, dst.
                $result = self::RESULT_PENDING;
            }

            $locked->save();
            $order->setRawAttributes($locked->getAttributes(), true);

            return $result;
        });
    }

    private function markPaid(PesanProgram $order, object $transaction): string
    {
        if (! $order->trashed() && in_array($order->status, self::PAID_STATUSES, true)) {
            return self::RESULT_ALREADY_PAID;
        }

        if ($order->trashed() || ! in_array($order->status, self::PENDING_STATUSES, true)) {
            // Contoh: pesanan sudah dibatalkan atau dihapus admin tetapi uang ternyata masuk.
            Log::warning('Midtrans: pembayaran masuk untuk pesanan non-pending, perlu dicek admin', [
                'order_id' => $order->order_id,
                'status' => $order->status,
                'dihapus' => $order->trashed(),
            ]);

            return self::RESULT_NEEDS_REVIEW;
        }

        $expected = (int) round((float) $order->harga);
        $received = (int) round((float) ($transaction->gross_amount ?? 0));

        if ($expected !== $received) {
            Log::error('Midtrans: nominal pembayaran tidak sesuai tagihan', [
                'order_id' => $order->order_id,
                'expected' => $expected,
                'received' => $received,
            ]);

            return self::RESULT_AMOUNT_MISMATCH;
        }

        $order->status = $order->status === self::STATUS_PROCESS_DP
            ? self::STATUS_PAID_DP
            : self::STATUS_PAID_FULL;
        $order->paid_at = $this->parseTime($transaction->settlement_time ?? $transaction->transaction_time ?? null);

        return self::RESULT_PAID;
    }

    private function markFailed(PesanProgram $order): string
    {
        if (in_array($order->status, self::PENDING_STATUSES, true)) {
            $order->status = self::STATUS_CANCELED;
        }

        return self::RESULT_CANCELED;
    }

    private function parseTime(?string $value): Carbon
    {
        if (! $value) {
            return now();
        }

        try {
            // Waktu dari Midtrans dalam zona Asia/Jakarta
            return Carbon::parse($value, 'Asia/Jakarta')->setTimezone(config('app.timezone'));
        } catch (\Throwable) {
            return now();
        }
    }
}
