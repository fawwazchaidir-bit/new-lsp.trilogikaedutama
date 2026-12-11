# Instruksi Kerja Paket 12: Cabut Kiriman Data LSP

Tanggal: 11 Desember 2026. Dasar kode: `main` `ac807aa0`.

> Rahasia internal. Bagikan hanya ke developer dan admin server yang mengerjakannya.

Paket 12 menghentikan pengiriman data peserta dari LSP (`lsp.trilogikaedutama.id`) ke web utama (`trilogikaedutama.id`). Pekerjaannya kecil: satu branch, sekitar 6 file kode dan 3 file dokumen, ditambah test.

## Ringkasan

Keputusan pemilik (11 Desember 2026): LSP adalah sistem tersendiri untuk sertifikasi kelompok, institusi, atau organisasi yang tidak lewat pendaftaran web utama. Karena itu, data peserta LSP tidak perlu dan tidak boleh lagi dikirim ke web utama.

Saat ini, setiap kali admin LSP mengubah status pendaftaran menjadi `diterima`, `WebUtamaPesertaService` mengirim nama, NIK, tanggal lahir, alamat, dan telepon peserta ke `POST https://trilogikaedutama.id/api/peserta/from-apl`. Pengiriman ini dibuat di Paket 8 dan sekarang dicabut.

| Diubah | Tidak diubah |
| --- | --- |
| Pemicu kiriman ke web utama dimatikan lewat sakelar `WEB_UTAMA_INTEGRASI` (bawaan mati) | Modul pendaftaran, pesanan, dan Midtrans di LSP |
| Pembacaan nama kunci lama `PESERTA_API_KEY` dan `REDESIGN_API_URL` dihapus | Alur APL-01, APL-02, FR.IA, dan admin sertifikasi selain kolom kirim |
| Kolom "Web Utama" dan tombol "Kirim ulang" di admin Sertifikasi disembunyikan selama sakelar mati | Kolom database `kirim_*` dan `web_utama_peserta_id` (dibiarkan, tanpa migrasi baru) |
| Tautan bayar di admin Pesan Program yang salah domain | Repo web utama (tidak ada perubahan) |

Kode pengiriman tidak dihapus. Sakelar dipakai supaya integrasi bisa dinyalakan kembali bila suatu saat pemilik memutuskan lain.

## Langkah server hari ini

Admin server menghentikan pengiriman sekarang juga, tanpa menunggu kode. Langkah pertama wajib selesai **sebelum Fase 2 di-deploy**, karena kode Fase 2 masih membaca nama kunci lama dan akan langsung mengirim data bila kuncinya terisi.

- [ ] **LSP**: di `.env` server, kosongkan `PESERTA_API_KEY` dan `REDESIGN_API_URL` (biarkan barisnya, isi tanpa nilai). Jalankan `php artisan config:cache`. Catat waktu perubahan.
- [ ] **Web utama**: pastikan `APL_API_KEY` di `.env` tidak diisi. Endpoint `/api/peserta/from-apl` menolak semua kiriman (401) selama kunci itu kosong.
- [ ] **Web utama**: cari baris `Peserta created from APL` dan `Peserta updated from APL` di `storage/logs/laravel*.log`. Catat `peserta_id` dan tanggalnya saja, tanpa menyalin data pribadi ke catatan atau chat.
- [ ] Serahkan daftar `peserta_id` itu ke pemilik. Pemilik yang memutuskan apakah baris peserta tersebut dihapus dari web utama, karena memuat NIK yang tidak dibutuhkan web utama.
- [ ] **LSP**: periksa `storage/logs/laravel.log` untuk `Failed to send peserta to redesign` atau `gagal kirim` setelah waktu perubahan. Seharusnya tidak ada kiriman baru.

## Persiapan developer

Developer bekerja di satu branch dari `main` terbaru dan menjalankan test di lingkungan uji, bukan dengan `.env` production.

1. Ambil `main` terbaru dari `fawwazchaidir-bit/new-lsp.trilogikaedutama` (saat dokumen ini ditulis: `ac807aa0`). Buat branch `perbaikan/paket-12-cabut-integrasi`.
2. Siapkan `.env` uji: salin `.env.example`, isi `APP_ENV=testing`, lalu `php artisan key:generate`. Jangan memakai `.env` yang berisi nilai server.
3. Pastikan test lama hijau sebelum mengubah apa pun: `php artisan test` (saat ini 159 test lulus).
4. Aturan kerja tetap berlaku:
   - tanpa force push dan tanpa menulis ulang riwayat;
   - setiap perubahan perilaku disertai feature test;
   - tidak ada rahasia, isi `.env` server, atau data peserta asli di diff, test, maupun deskripsi PR;
   - migrasi hanya bergerak maju (paket ini tidak butuh migrasi baru).

## Langkah kode

Semua nomor baris merujuk ke `main` `ac807aa0`. Kerjakan berurutan; langkah 1 menjadi dasar langkah 2 sampai 4.

### 1. Sakelar integrasi di `config/services.php` (baris 22–27)

Sekarang:

```php
'web_utama' => [
    'url' => env('WEB_UTAMA_API_URL', env('REDESIGN_API_URL')),
    'api_key' => env('APL_API_KEY', env('PESERTA_API_KEY')),
],
```

- Tambahkan kunci `enabled` yang membaca `WEB_UTAMA_INTEGRASI` sebagai boolean, dengan bawaan `false`.
- Hapus cadangan `env('REDESIGN_API_URL')` dan `env('PESERTA_API_KEY')`. Yang dibaca hanya `WEB_UTAMA_API_URL` dan `APL_API_KEY`.
- Perbarui komentar di atasnya: integrasi nonaktif atas keputusan pemilik 11 Desember 2026.

### 2. Pemicu kiriman di `app/Http/Controllers/DataSertifikasiController.php`

- `updateStatus` (baris 101–123): panggilan `$webUtama->kirim($data)` di baris 114–116 hanya dijalankan bila `config('services.web_utama.enabled')` bernilai benar. Saat mati, `terkirim` di respons JSON bernilai `null` dan tidak ada catatan gagal kirim.
- `kirimUlang` (baris 125–136): saat sakelar mati, jawab `abort(404)` sebelum memeriksa apa pun.
- `app/Services/WebUtamaPesertaService.php::kirim` (baris 45): tambahkan penjagaan yang sama di awal method, supaya pemanggil lain di masa depan tidak bisa mengirim saat sakelar mati. Kembalikan `false` tanpa memanggil `catat()`, jadi kolom `kirim_*` tidak diisi.

### 3. Tampilan admin di `resources/views/dataSertifikasi/index.blade.php`

- Kolom header "Web Utama" (baris 47) dan isinya (baris 96–108, termasuk form ke `route('sertifikasi.kirim-ulang', ...)`) hanya ditampilkan bila sakelar menyala. Jumlah kolom header dan isi harus tetap sama supaya tabel tidak rusak.
- Rute `sertifikasi.kirim-ulang` di `routes/web.php` baris 168 dibiarkan; penolakan ditangani di controller (langkah 2).

### 4. Tautan bayar di `resources/views/pesan_program/show.blade.php`

- Baris 184 menyalin `https://trilogikaedutama.id/pay-program/{{ $pesanProgram->order_id }}`, yaitu domain **web utama**. Ganti dengan `{{ route('pay.program', $pesanProgram->uuid) }}`. Rute `/pay-program/{uuid}` mencari berdasarkan `uuid`; `order_id` sama dengan `uuid` (lihat `PageController` baris 167), tetapi `uuid` adalah kunci yang dipakai rute.
- Baris 114 (teks `title` contoh tautan): ganti contoh domainnya agar tidak menyebut web utama, atau tampilkan tautan dari `route()` yang sama.
- Bila tautan dibangun di JavaScript, sisipkan dengan `@json(...)`, bukan disambung sebagai string.

### 5. Dokumen dan contoh konfigurasi

- `.env.example` baris 86–90: tambahkan `WEB_UTAMA_INTEGRASI=false` dengan komentar bahwa integrasi nonaktif atas keputusan pemilik, dan bahwa `WEB_UTAMA_API_URL` serta `APL_API_KEY` hanya dipakai bila sakelar dinyalakan.
- `docs/DEPLOY.md` baris 42 dan 68: ganti instruksi "isi `APL_API_KEY` yang sama di kedua `.env`" dengan: integrasi nonaktif, biarkan kosong; kosongkan juga `PESERTA_API_KEY` dan `REDESIGN_API_URL` lama.
- README: satu kalimat di bagian konfigurasi bahwa LSP tidak mengirim data ke web utama, dan cara menyalakannya bila pemilik memutuskan lain.

## Test wajib dan kriteria selesai

Paket selesai bila keenam test baru di bawah lulus, test integrasi lama tetap lulus dengan sakelar menyala, dan seluruh suite hijau di CI GitHub.

**Test baru** (misalnya di `tests/Feature/Integrasi/IntegrasiNonaktifTest.php`), semuanya dengan `PESERTA_API_KEY`, `REDESIGN_API_URL`, `WEB_UTAMA_API_URL`, dan `APL_API_KEY` **terisi** nilai rekaan, supaya terbukti bahwa sakelar yang menentukan, bukan kosong-tidaknya kunci:

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Admin mengubah status menjadi `diterima` dengan sakelar mati | `Http::assertNothingSent()`; kolom `kirim_status`, `kirim_pesan`, `kirim_at` tetap kosong |
| 2 | `POST` ke rute `sertifikasi.kirim-ulang` dengan sakelar mati | 404, tidak ada permintaan HTTP |
| 3 | Halaman admin Sertifikasi dengan sakelar mati | Tidak memuat teks "Web Utama" dan tombol kirim ulang |
| 4 | Konfigurasi bawaan tanpa `WEB_UTAMA_INTEGRASI` | `config('services.web_utama.enabled')` bernilai `false` |
| 5 | Hanya `PESERTA_API_KEY` dan `REDESIGN_API_URL` lama yang terisi, sakelar menyala | Tidak ada kiriman, karena nama lama tidak lagi dibaca |
| 6 | Halaman detail Pesan Program | Tautan bayar diawali `config('app.url')` dan memakai `uuid`; tidak memuat `trilogikaedutama.id/pay-program` |

**Test lama yang disesuaikan:**

- `tests/Feature/Integrasi/WebUtamaTest.php` (8 test): nyalakan sakelar di `beforeEach`, misalnya `config(['services.web_utama.enabled' => true])`. Isi pengujiannya jangan dilemahkan; test ini menjaga perilaku bila integrasi suatu saat dinyalakan.
- `tests/Feature/Security/PesertaApiKeyTest.php`: ganti rujukan nama lama `PESERTA_API_KEY` sesuai langkah kode 1. Pastikan tetap menguji bahwa kunci tidak punya nilai bawaan.

**Uji manual di lokal:**

- [ ] Ubah status satu pendaftaran contoh menjadi `diterima`; tidak ada pesan gagal kirim dan kolom "Web Utama" tidak tampil.
- [ ] Buka detail satu pesanan contoh, klik salin tautan bayar, lalu tempel; domainnya domain LSP lokal.
- [ ] Nyalakan `WEB_UTAMA_INTEGRASI=true` sementara; kolom dan tombol muncul kembali. Matikan lagi setelahnya.

Kriteria selesai:

- [ ] 6 test baru lulus, dan test lama di atas lulus setelah disesuaikan.
- [ ] `php artisan test` lulus seluruhnya, dan CI GitHub Actions di PR hijau.
- [ ] Tidak ada lagi `env('PESERTA_API_KEY')` atau `env('REDESIGN_API_URL')` di `config/`.
- [ ] `grep -rn "trilogikaedutama.id/pay-program" resources` tidak menemukan hasil.

## Serah terima dan deploy

Developer berhenti setelah push branch dan menulis draf PR. Membuka PR dan merge hanya dilakukan dari sesi audit, atas otoritas pemilik.

1. Push branch `perbaikan/paket-12-cabut-integrasi` setelah pemilik setuju.
2. Tulis draf deskripsi PR di `.pr-drafts/paket-12.md` (folder utama LSP, tidak ikut Git), dengan isi:
   - judul `Paket 12: cabut kiriman data LSP ke web utama`;
   - daftar perubahan per file;
   - hasil test (jumlah lulus sebelum dan sesudah);
   - langkah deploy (di bawah);
   - baris penutup `🤖 Generated with [Claude Code](https://claude.com/claude-code)` bila dikerjakan dengan Claude Code.
3. **Jangan membuka PR dan jangan merge.** Sesi audit memeriksa branch, membuka PR, menunggu CI, lalu merge.

**Urutan deploy** (Paket 12 di-deploy bersama atau sesudah Fase 2):

1. Backup database LSP dan folder aplikasi, sesuai `docs/DEPLOY.md` bagian rilis tukar folder.
2. Pastikan langkah server di atas sudah dikerjakan (`PESERTA_API_KEY` dan `REDESIGN_API_URL` kosong).
3. Pastikan `WEB_UTAMA_INTEGRASI` tidak ada atau bernilai `false` di `.env` LSP.
4. Deploy kode, lalu jalankan `php artisan config:cache`, `route:cache`, dan `view:cache`.
5. Uji di server: ubah status satu pendaftaran uji menjadi `diterima`, pastikan tidak ada kiriman di log LSP dan tidak ada `Peserta created from APL` baru di log web utama.

Tidak ada yang perlu diubah di repo web utama. Branch web utama `perbaikan/paket-8b-matikan-modul-apl` tetap ditahan sampai pemilik memutuskan apakah modul APL web utama masih dipakai peserta reguler.
