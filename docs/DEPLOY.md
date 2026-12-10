# Prosedur deploy LSP (cPanel)

Jangan pernah menjalankan `php artisan test` di server.

Pakai PHP 8 dengan path lengkap bila `php` bawaan server bukan versi 8 (contoh cPanel:
`/opt/cpanel/ea-php82/root/usr/bin/php`). Cek dulu dengan `php -v`.

## Setiap deploy

1. **Backup database** dan folder `storage/app`.
2. Ambil kode terbaru.
3. `composer install --no-dev --optimize-autoloader`
4. **Salin proteksi folder unggahan** (folder `storage/` tidak ikut Git):

   ```bash
   cp deploy/storage-htaccess storage/app/public/.htaccess
   ```

5. `php artisan migrate --force`
6. `php artisan config:cache`
7. `php artisan route:cache`

## Sekali saja: pindahkan tanda tangan lama

Tanda tangan sekarang disimpan di `storage/app/private`. Pindahkan file lama dari folder publik:

```bash
php artisan signatures:move-to-private
```

Bila perintah menyebut file **bukan gambar**, itu tanda insiden: file dipindahkan ke
`storage/app/private/karantina-signatures`. Jangan dihapus; laporkan ke pemilik proyek.

## Urutan deploy integrasi APL

Web utama **lebih dulu** (atau bersamaan), baru LSP. Bila LSP lebih dulu, kirimannya ditolak aturan
lama web utama. Isi `APL_API_KEY` yang sama di kedua `.env` (kunci baru, berbeda dari kunci LMS).
Kiriman yang gagal bisa diulang lewat tombol "Kirim ulang" di halaman Data Sertifikasi.

Kode skema yang dikirim adalah **nomor skema LSP**. Pastikan nomor skema di web utama sama.

## Periksa setelah deploy

- Gambar di situs tetap tampil.
- File uji `.php` di `storage/app/public` menjawab **403**, lalu hapus file uji itu.
  Bila semua gambar di folder itu menjadi error 500, hapus blok `mod_mime` di
  `storage/app/public/.htaccess` (hosting tidak mengizinkan `RemoveHandler`).
- `/.env`, `/storage/`, dan `/vendor/` menjawab 403 atau 404.

## Cron (sekali saja)

Status pembayaran dicocokkan dengan Midtrans tiap 10 menit lewat scheduler Laravel:

```cron
* * * * * cd /path/ke/lsp && php artisan schedule:run >> /dev/null 2>&1
```

## `.env` yang wajib ada

Lihat `.env.example`. Di production:

- `MIDTRANS_SERVER_KEY` wajib; bila kosong aplikasi menolak jalan.
- `WEB_UTAMA_API_URL` dan `APL_API_KEY` harus sama dengan di web utama; bila kosong data peserta
  tidak dikirim dan pendaftaran ditandai "Gagal" (bisa dikirim ulang).
- `SEED_*_PASSWORD` hanya diisi saat `db:seed`, lalu dikosongkan lagi.
- `SESSION_SECURE_COOKIE=true`
