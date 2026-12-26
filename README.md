# LSP Trilogika Edutama

Aplikasi sertifikasi kompetensi LSP Trilogika Edutama untuk kelompok dan institusi: peserta mendaftar, mengisi APL-01 dan APL-02, lalu asesor menilainya. Aplikasi ini terpisah dari pendaftaran program di web utama (`trilogikaedutama.id`), tetapi peserta yang pendaftarannya diterima dapat dikirim ke sana supaya sertifikatnya diterbitkan di web utama.

Laravel 10, Livewire 4, PHP 8.2 (minimal 8.1 menurut `composer.json`), MySQL. Test memakai Pest. Selain alur sertifikasi, aplikasi ini masih memuat halaman publik: beranda (landing dengan tombol Login dan Register), galeri, serta halaman detail program, artikel, dan portofolio yang dibuka lewat alamat langsung (`/program/{slug}`, `/article/{slug}`, `/portofolio/{slug}`); daftar program dan artikel ada di web utama. Ada juga formulir pendaftaran program berbayar lewat Midtrans dan formulir iklan Facebook.

## Alur utama

1. **Daftar akun.** Peserta membuat akun lewat halaman Register.
2. **Form APL 01** (menu peserta). Tiga langkah: *Isi Form Aplikasi* (data diri, memilih Program Sertifikasi dan Tujuan Assessment; pendaftaran berstatus `daftar` saat form disimpan), *Upload Bukti Persyaratan* (tiap berkas maksimal 2 MB, tersimpan otomatis, lalu tombol *Kirim Bukti Persyaratan*), dan *Tunggu Konfirmasi Admin*. Menyimpan ulang Form APL 01, termasuk sesudah diterima, mengembalikan semua pendaftaran peserta itu ke `daftar` dan mengosongkan penyetujunya, sehingga admin harus menyetujui ulang. Selama itu APL-02 tidak bisa diisi atau di-review (jawaban yang sudah tersimpan tetap ada), dan data dikirim ke web utama lagi saat pendaftaran diterima kembali bila integrasi menyala.
3. **Persetujuan admin.** Admin atau super-admin membuka **Sertifikasi → Review APL 01**, memeriksa dokumen, lalu mengubah status pendaftaran menjadi `diterima` atau `tidak diterima`. Di halaman yang sama, PDF APL-01 hanya aktif untuk pendaftaran `diterima`, dan *Tambah Data APL Manual* (`/admin/apl-manual/create`) membuat akun peserta baru dengan password yang diisi admin, berstatus `daftar`. Saat status menjadi `diterima` dan integrasi menyala, data peserta dikirim ke web utama ([kontraknya](docs/KONTRAK-APL-WEB-UTAMA.md)).
4. **Form APL 02** (menu peserta, hanya untuk pendaftaran yang `diterima`). Peserta menilai diri (kompeten atau belum kompeten) pada tiap KUK skemanya beserta bukti pendukung, lalu menekan *Simpan & Kirim APL-02*. Staf (asesor, admin, super-admin) juga dapat mengisikannya dari **Review APL 02**: *Simpan draf untuk peserta*, atau *Simpan dan catat persetujuan di kertas*.
5. **Review asesor** (menu **Review APL 02**). Asesor memeriksa jawaban, lalu menetapkan hasil `kompeten` atau `belum_kompeten` beserta catatan. Review baru bisa disimpan setelah peserta mengirim APL-02 (atau staf mencatat persetujuan di kertas), dan ditolak bila halaman sudah usang (isian berubah sejak dibuka) atau pendaftarannya tidak lagi `diterima`. Sesudah review tersimpan, APL-02 terkunci dan tidak bisa diubah lagi. Dari daftar Review APL 02, admin dan asesor mengunduh PDF APL-02 lewat ikon PDF; tombol *Review* membuka halaman detail, tempat **FR.IA.01** (Checklist Observasi) dan **FR.IA.03** (Pertanyaan Mendukung Observasi) diisi.

## Peran

Ada empat peran (`User::ROLES`). Hak ditentukan di `routes/web.php` (middleware peran), `app/Policies/UserPolicy.php`, `app/Livewire/Asesmen/AsesmenForm.php`, dan `User::STAFF_ROLES`. Semua peran juga memiliki menu Profil dan Logout.

| Peran | Menu di sidebar | Hak |
| --- | --- | --- |
| `guest` (peserta) | Dashboard, Form APL 01, Form APL 02 | Mengisi APL-01 dan APL-02 miliknya sendiri. |
| `asesor` | Dashboard, Review APL 02 | Membuka dan me-review **semua** APL-02 (tidak dibatasi per asesor), mengisikan APL-02 untuk peserta, mengisi FR.IA.01 dan FR.IA.03, mengunduh PDF APL-02, dan mengunggah tanda tangan di Profil. |
| `admin` | Dashboard, Sertifikasi (Skema, Review APL 01, Review APL 02), Manajemen User | Semua hak asesor, ditambah skema dan unit kompetensi, Review APL 01, APL manual, kirim ulang ke web utama, dan pengelolaan konten situs (kartu, program, artikel, portofolio, partner, pesanan program, iklan dan pesan Facebook; tidak satu pun ada di sidebar, rutenya aktif dan hanya bisa dibuka lewat alamat langsung). Di Manajemen User, admin hanya boleh menyunting nama dan email akun peserta. |
| `super-admin` | sama dengan `admin` | Semua hak admin, ditambah membuat akun, mengubah peran, dan menghapus akun (tidak bisa untuk akunnya sendiri). |

Akun super-admin pertama dibuat dengan mendaftarkan akun biasa (halaman Register), lalu menjalankan:

```bash
php artisan users:make-super-admin <email>
```

## Setup lokal

```bash
git clone https://github.com/fawwazchaidir-bit/new-lsp.trilogikaedutama.git
cd new-lsp.trilogikaedutama
cp .env.example .env
composer install
php artisan key:generate
```

`composer install` membutuhkan ekstensi PHP `gd`, `zip`, `mbstring`, `xml`, dan `fileinfo` (`intl` dianjurkan), ditambah `pdo_mysql` untuk MySQL dan `pdo_sqlite` untuk `php artisan test`.

Buat database MySQL kosong, isi `DB_*` di `.env`, lalu isi `SEED_ADMIN_PASSWORD`, `SEED_GUEST_PASSWORD`, dan `SEED_ASESOR_PASSWORD` (password akun bawaan; bila dikosongkan di luar production, seeder membuat password acak dan mencetaknya **sekali** di konsol). Sesudah itu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan test
php artisan serve
```

Kosongkan `SEED_*_PASSWORD` lagi setelah seeding. `php artisan serve` berjalan terus, jadi jalankan di terminal tersendiri setelah test selesai. Aset front-end sudah ikut repo (`public/build`, `public/mazer`), jadi `npm install` tidak diperlukan untuk menjalankan aplikasi.

`php artisan test` memakai SQLite di memori dan memaksa pengaturan ujinya sendiri (`phpunit.xml`): database, kunci Midtrans, dan kunci web utama di `.env` tidak disentuh.

Catatan: satu test (`KebersihanKodeTest`, "A. alamat detail pesan FB tidak menampilkan data") gagal bila `.env` memuat `APP_DEBUG=true` (bawaan `.env.example`). Penyebabnya halaman galat mode debug ikut mencetak kode test itu sendiri, bukan data yang bocor. CI tidak terpengaruh karena `.env`-nya hanya berisi `APP_ENV=testing`. Sampai test itu diperbaiki, set `APP_DEBUG=false` di `.env` sebelum menjalankan `php artisan test`.

## Konfigurasi penting

Daftar lengkap ada di `.env.example`. Yang perlu diperhatikan di **production** (nilainya tidak ditulis di repo):

| Variabel | Catatan |
| --- | --- |
| `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `APP_KEY` | Bawaan `.env.example` adalah `local` dan `APP_DEBUG=true`. |
| `DB_*` | Koneksi MySQL. |
| `SESSION_SECURE_COOKIE` | `true` di server HTTPS (bawaan `.env.example`: `false`). |
| `MIDTRANS_SERVER_KEY` | **Wajib.** Bila kosong, aplikasi menolak jalan di production. |
| `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION` | Kunci sandbox berawalan `SB-Mid-` dan `MIDTRANS_IS_PRODUCTION=false`; kunci production dengan `true`. |
| `MIDTRANS_IS_SANITIZED`, `MIDTRANS_IS_3DS`, `MIDTRANS_URI`, `MIDTRANS_NOTIFICATION_URL`, `MIDTRANS_RECONCILE_LOOKBACK_HOURS` | Opsional; bawaannya dijelaskan di `.env.example`. |
| `WEB_UTAMA_INTEGRASI`, `WEB_UTAMA_API_URL`, `APL_API_KEY` | Integrasi ke web utama. Sakelar bawaan **mati**; isi dan nyalakan hanya mengikuti `docs/DEPLOY.md`. `APL_API_KEY` harus sama dengan di web utama. |
| `SEED_ADMIN_PASSWORD`, `SEED_GUEST_PASSWORD`, `SEED_ASESOR_PASSWORD` | Hanya untuk `db:seed`. Di production seeder berhenti bila password akun yang akan dibuat kosong. |
| `MAIL_*` | Email keluar, mis. lupa password. Bawaan `.env.example` mengarah ke Mailpit lokal. |
| `GOOGLE_CLIENT_*`, `GITHUB_CLIENT_*` | Login sosial, opsional. |

Setelah mengubah `.env` di server yang memakai cache, jalankan `php artisan config:cache`.

## Deploy

Prosedur lengkap (backup, rilis dengan tukar folder, uji migrasi, rollback, dan catatan server production) ada di [`docs/DEPLOY.md`](docs/DEPLOY.md); jangan menyalinnya ke tempat lain. Tiga hal yang sering terlewat:

- **Batas unggahan server** untuk bukti persyaratan (Paket 15): atur `upload_max_filesize` dan `post_max_size` **sebelum** deploy, lalu periksa lagi sesudah tukar folder.
- **Uji migrasi di salinan database MySQL** sebelum menukar folder; jangan menjalankan `migrate` di folder baru selagi `.env`-nya masih menunjuk database live.
- **Cron** `php artisan schedule:run` tiap menit. Tanpa cron, status pembayaran Midtrans tidak dicocokkan ulang (`payments:sync-pending`, tiap 10 menit).

Jangan menjalankan `php artisan test` di server.

## Susunan hosting

LSP berjalan di folder `public_html/lsp.trilogikaedutama.id` di dalam akun hosting web utama, dan `.htaccess` web utama mengecualikan folder itu dari aturan pengalihannya. Menurut `docs/DEPLOY.md`, LMS juga ada di akun yang sama. Akibatnya, celah di salah satu dari ketiga aplikasi itu (web utama, LSP, LMS) berpotensi berdampak ke yang lain, dan isolasi hosting belum diputuskan pemilik (keterangan per 25 Desember 2026). `.htaccess` web utama hanya mengecualikan folder LSP, bukan LMS.

## Dokumen lain

| Dokumen | Isi |
| --- | --- |
| [`docs/DEPLOY.md`](docs/DEPLOY.md) | Prosedur deploy cPanel, langkah menyalakan integrasi ke web utama, batas unggahan, cron, dan kondisi server production. |
| [`docs/KONTRAK-APL-WEB-UTAMA.md`](docs/KONTRAK-APL-WEB-UTAMA.md) | Kontrak kiriman data peserta dari LSP ke web utama; isinya sama dengan salinan di repo web utama. |
| [`docs/deploy-log/`](docs/deploy-log/) | Catatan tiap deploy ke production. |
| [`docs/instruksi-kerja/`](docs/instruksi-kerja/) | Instruksi kerja per paket perbaikan. Rahasia internal: dibagikan hanya ke developer yang mengerjakannya. |

## Aturan kerja

1. Satu paket = satu branch (`perbaikan/paket-N-...`) = satu Pull Request.
2. PR dibuka dan di-merge hanya lewat sesi audit, bukan oleh pembuat perubahannya. Tanpa force push.
3. `php artisan test` harus lulus sebelum dan sesudah perubahan, dan test lama tidak dihapus atau dilemahkan. CI (`.github/workflows/tests.yml`) menjalankan seluruh test dan memeriksa gaya kode (Pint) untuk file PHP baru.
4. Jangan memasukkan password, kunci, nilai `.env`, nama user cPanel, atau data peserta asli ke kode, test, dokumen, maupun commit. Pakai data CONTOH.
