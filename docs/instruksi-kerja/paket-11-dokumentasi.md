# Instruksi Kerja Paket 11: Dokumentasi LSP dan Kontrak Integrasi

Tanggal: 25 Desember 2026. Dasar kode: LSP `main` `15f9c1c9`, web utama `main` `91f5f915`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket 11 menulis dokumentasi yang selama ini belum ada: README LSP yang sebenarnya, dan satu dokumen kontrak untuk kiriman data LSP ke web utama. Paket ini juga merapikan dokumen web utama yang sudah basi. Ukuran: kecil, dua branch (satu per repo). Isinya hanya dokumentasi, kecuali bagian D yang mengubah satu konfigurasi.

**Aturan utama:** tulis hanya yang benar menurut kode di `main`. Setiap perintah, nama variabel, dan alamat yang ditulis harus dicek ke kodenya. Jangan menyalin nilai `.env` server, kunci, password, nama user cPanel, atau data peserta ke dokumen.

## A. README LSP

`README.md` di repo LSP masih berisi teks bawaan Laravel (baris 14–70), ditambah satu bagian "Konfigurasi" (baris 10–12) dari Paket 12. Ganti seluruhnya dengan README yang menjelaskan aplikasi ini:

1. **Apa ini**: aplikasi sertifikasi kompetensi LSP Trilogika Edutama untuk kelompok dan institusi, terpisah dari pendaftaran web utama. Laravel 10, PHP 8.2, MySQL.
2. **Alur utama**, dengan nama menu yang tampil di aplikasi: pendaftaran akun, APL-01 (data diri dan bukti persyaratan), persetujuan admin, APL-02 (diisi peserta atau diisikan staf), review asesor, FR.IA.01 dan FR.IA.03, PDF APL-01 dan APL-02.
3. **Peran**: `super-admin`, `admin`, `asesor`, `guest` (peserta), dengan hak masing-masing sesuai `routes/web.php` dan `Apl02ReviewController`. Sebutkan bahwa akun super-admin pertama dibuat dengan `php artisan users:make-super-admin <email>`.
4. **Setup lokal**: clone, `cp .env.example .env`, `composer install`, `php artisan key:generate`, `php artisan migrate --seed` dengan password akun bawaan dari `SEED_*_PASSWORD`, `php artisan test`. Tulis bahwa test memakai SQLite memori dan tidak menyentuh database di `.env`.
5. **Konfigurasi penting**: tabel kunci `.env` yang wajib di production, merujuk ke `.env.example`. Termasuk `MIDTRANS_*`, `WEB_UTAMA_INTEGRASI`, `WEB_UTAMA_API_URL`, `APL_API_KEY`, dan `SESSION_SECURE_COOKIE`. Jangan menulis nilainya.
6. **Deploy**: satu paragraf yang merujuk ke `docs/DEPLOY.md`, tanpa menyalin isinya. Sebutkan tiga hal yang sering terlewat: batas unggahan server (Paket 15), uji migrasi di salinan MySQL, dan cron `schedule:run`.
7. **Dokumen lain**: daftar dan satu kalimat per file di `docs/`, termasuk `docs/instruksi-kerja/`.
8. **Aturan kerja**: satu paket satu branch, PR dan merge hanya lewat sesi audit, tanpa force push, test wajib, tanpa rahasia dan data peserta di repo.

Panjang wajar: satu sampai dua layar. Detail teknis tetap di `docs/DEPLOY.md`.

## B. Dokumen kontrak integrasi APL

Buat `docs/KONTRAK-APL-WEB-UTAMA.md` di repo LSP, lalu salin **isi yang sama** ke repo web utama dengan nama yang sama. Dokumen ini menggantikan penjelasan yang sekarang tersebar di `docs/DEPLOY.md` LSP (bagian "Integrasi ke web utama"), README, dan komentar kode.

Isi yang wajib, semuanya dicek ke kode:

| Bagian | Sumber di kode |
| --- | --- |
| Tujuan: peserta LSP yang diterima dikirim ke web utama supaya sertifikatnya bisa diterbitkan di sana (keputusan pemilik 11 Desember 2026) | `docs/DEPLOY.md` LSP |
| Sakelar `WEB_UTAMA_INTEGRASI` (bawaan mati), `WEB_UTAMA_API_URL`, dan `APL_API_KEY` di LSP; `APL_API_KEY` yang sama di web utama | LSP `config/services.php` baris 25–30 |
| Kapan dikirim: saat status pendaftaran berubah menjadi `diterima`, serta tombol "Kirim ulang" | LSP `DataSertifikasiController::updateStatus` dan `kirimUlang` |
| Permintaan: `POST {WEB_UTAMA_API_URL}/api/peserta/from-apl`, header `X-API-Key` | LSP `app/Services/WebUtamaPesertaService.php` |
| Daftar field, tipe, wajib atau tidak, batas panjang, kosakata `jenis_kelamin` (`L`/`P`), dan `kode_skema` | Konstanta `ATURAN` dan method `payload()` di `WebUtamaPesertaService`; validasi di web utama `app/Http/Controllers/API/PesertaController.php` |
| Contoh payload | Rujuk ke `tests/Fixtures/apl-peserta-CONTOH.json` di kedua repo, jangan menyalin data baru |
| Aturan penerimaan web utama: peserta baru dibuat; peserta lama hanya kolom kosong yang diisi; NIK berbeda ditolak; nama berbeda ditolak kecuali NIK dan email sama-sama cocok; `status` dan `program_id` tidak pernah diterima dari LSP | Web utama `PesertaController::storeFromApl` dan method bantunya |
| Kode jawaban: 200/201, 401 (kunci salah atau kosong), 422 (beserta contoh pesan), 500; dan cara LSP mencatat serta menampilkannya ke admin | Kedua controller |
| Batasan yang diketahui: satu baris peserta di web utama hanya menyimpan satu `kode_skema`; kiriman Januari 2026 tidak tercatat di kolom status kiriman, dan mengirim ulang mereka tidak mengganti data (aturan isi-kosong) | Catatan tinjauan PR #57 web utama dan `docs/DEPLOY.md` LSP |
| Rotasi kunci: buat dengan `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`, pasang di kedua `.env`, `config:cache` di keduanya | `docs/DEPLOY.md` LSP |
| Test kontrak di kedua repo dan aturan bahwa perubahan kontrak harus mengubah keduanya dalam waktu bersamaan | LSP `tests/Feature/Integrasi/`, web utama `tests/Feature/Api/KontrakAplLspTest.php` |

Setelah dokumen ini ada, ringkas bagian "Integrasi ke web utama" di `docs/DEPLOY.md` LSP menjadi langkah deploy saja, dengan rujukan ke dokumen kontrak.

## C. Dokumen web utama yang basi

Di repo web utama, branch dari `main` terbaru (repo ini aktif dikerjakan tim lain, jadi ambil yang terbaru tepat sebelum mulai):

1. `docs/TUGAS-DEVELOPER.md` baris 396–399, "Bug lama yang ditemukan, belum diperbaiki", masih menyebut tiga bug yang sudah diperbaiki: `PesanProgramController@updateStatus`, rute `/admin/getDataSertifikasi`, dan `FbAdsController::update`. Periksa masing-masing di kode web utama, lalu tandai sebagai sudah diperbaiki beserta tempatnya, atau hapus dari daftar. Jangan menandai sesuatu sebagai sudah diperbaiki tanpa memeriksa kodenya.
2. `README.md` web utama belum menyebut integrasi dengan LSP. Tambahkan satu baris di tabel "Dokumentasi" yang merujuk ke `docs/KONTRAK-APL-WEB-UTAMA.md`, dan baris `APL_API_KEY` di tabel konfigurasi produksi.
3. `routes/api.php` baris 25, 28, dan 31: komentar berbahasa Inggris. Samakan bahasanya dengan komentar baris 23. Ubah komentar saja, jangan kodenya.

## D. CORS web utama

`config/cors.php` web utama baris 22 mengizinkan semua origin (`'*'`) untuk `api/*`. Endpoint APL dan LMS dipanggil antar-server dengan header kunci, jadi tidak membutuhkan CORS.

1. **Periksa dulu** apakah ada halaman di browser yang memanggil `api/*` web utama dari domain lain, misalnya validasi sertifikat dari LMS atau halaman lain. Cari di repo web utama, LSP, dan tanyakan tim LMS. Catat hasilnya di draf PR.
2. Bila tidak ada, ganti `'*'` dengan daftar domain Trilogika Edutama yang memang memanggil dari browser. Bila tidak ada sama sekali, kosongkan.
3. Bila ragu, **jangan** ubah. Laporkan ke pemilik di draf PR.

## E. Susunan hosting

Tambahkan satu paragraf di README kedua repo: LSP berjalan di folder `public_html/lsp.trilogikaedutama.id` di dalam akun hosting web utama, dan `.htaccess` web utama mengecualikan folder itu. Akibatnya, celah di salah satu aplikasi berdampak ke keduanya, dan isolasi hosting belum diputuskan pemilik. Jangan menulis nama user cPanel atau alamat server.

## Persiapan dan aturan kerja

1. LSP: branch `perbaikan/paket-11-dokumentasi` dari `main` terbaru. Web utama: branch `perbaikan/paket-11-dokumentasi` dari `main` terbaru.
2. Bagian A, B, dan E (LSP) tidak memerlukan `.env`. Bagian D mengubah konfigurasi, jadi jalankan `php artisan test` di web utama sebelum dan sesudah.
3. Tanpa force push. Tidak ada rahasia, nilai `.env`, nama user cPanel, atau data peserta di dokumen, diff, atau deskripsi PR.

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Setiap perintah di README LSP dicoba di salinan bersih | Berjalan sesuai yang ditulis |
| 2 | Setiap nama variabel `.env` di README dan dokumen kontrak | Ada di `.env.example` dan dipakai di `config/` |
| 3 | Setiap field di dokumen kontrak | Sama dengan `ATURAN` di LSP dan validasi di web utama |
| 4 | `git grep -nE "trij|password=|APL_API_KEY=[^ ]"` pada dokumen baru | Tidak ada hasil |
| 5 | Web utama sesudah bagian D | Seluruh test lulus |
| 6 | Tautan antar-dokumen | Semua mengarah ke file yang ada |

## Serah terima

- Push kedua branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-11-lsp.md` dan `.pr-drafts/paket-11-web-utama.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Bagian D (CORS) baru berlaku setelah web utama di-deploy. Sebutkan hasil pemeriksaan pemanggil browser di draf PR.
