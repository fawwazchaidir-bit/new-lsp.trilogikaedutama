# Instruksi Kerja Paket 17: Error 500 karena Rute Tanpa View

Tanggal: 25 Desember 2026. Dasar kode: `main` `06523574` (Paket 10 dan instruksi 16b sudah di-merge). Bagian D ditambahkan pada hari yang sama dari temuan developer.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket kecil, satu branch, tanpa migrasi, tanpa perubahan `.env`. Kerjakan **sesudah Paket 16b** di-merge (urutan: Paket 11 → Paket 16b → Paket 17).

## Masalah

Dua alamat masih terdaftar di rute, tetapi view yang dipanggil sudah tidak ada. Membukanya menghasilkan error 500 (`View [...] not found`).

| Alamat | Yang dipanggil | Sebab |
| --- | --- | --- |
| `GET /metamassage` (publik, tanpa login) | Closure di `routes/web.php` baris 47–49: `view('layouts/meta/fb_massage')` | View dibuat di commit `192c70b9` (25 Nov 2024), lalu **dihapus** di commit `2ebfa215` (6 Des 2024, "fb ads pixel"). Rutenya tertinggal |
| `GET /admin/pesan-program/create` (admin) | `PesanProgramController::create()` baris 80–83: `view('pesan_program.add_program')` | View `add_program` tidak ada. `store()` baris 88 kosong (`{}`), jadi `POST /admin/pesan-program` juga tidak melakukan apa pun |

Fakta pendukung:

- Pesan sukses formulir iklan Meta kini tampil sebagai **modal** di halaman yang sama (`resources/views/layouts/meta/fb_ads.blade.php`, sesudah `fetch` ke `meta.store` baris 175). Tidak ada lagi yang mengarah ke `/metamassage`: rute bernama `metamassage` tidak dipakai di view, controller, maupun test.
- Pesanan program dibuat peserta lewat `POST /pesan-program/store` (`PageController::pesanProgramStore`), bukan dari menu admin. Tidak ada tautan ke `pesan-program.create` atau `pesan-program.store` di view mana pun.

## A. Hapus rute `/metamassage`

1. Hapus blok `Route::get('/metamassage', ...)->name('metamassage');` di `routes/web.php` baris 47–49.
2. Rute `page.meta` (`/meta/{link}`) dan `meta.store` (`POST /meta/sukses`) **tetap**. Keduanya dipakai dan sudah dijaga test Paket 10 (`tests/Feature/Pages/KebersihanKodeTest.php` baris 57–60).
3. Jangan membuat ulang view `fb_massage`.

## B. Tutup `create` dan `store` admin pesan-program

1. `routes/web.php` baris 137: ubah menjadi `Route::resource('/admin/pesan-program', PesanProgramController::class)->except(['create', 'store']);`
2. Hapus method `create()` dan `store()` beserta komentar docblock-nya di `PesanProgramController` (baris 77–88).
3. Rute lain tetap: `index`, `show`, `edit`, `update`, `destroy`, `pesan.program.export` (baris 136), dan `pesan-program.update-status` (baris 174). Rute publik `pesan.program.store` (baris 53) **tidak** disentuh.

## C. Test penjaga: tidak ada halaman GET yang error 500

Tambahkan satu test yang menelusuri **semua rute GET tanpa parameter** dan memastikan tidak ada yang menghasilkan 500. Tujuannya agar rute tanpa view seperti di atas langsung ketahuan di CI.

- Jalankan dua kali: sebagai tamu, dan sebagai `super-admin` (data CONTOH dari factory).
- Lewati rute yang memakai parameter (`{...}`), rute `_ignition`/`sanctum`/`livewire`, dan rute yang memang memanggil layanan luar (misalnya pengalihan Socialite). Setiap rute yang dilewati **wajib** tercantum di daftar pengecualian di dalam test beserta alasannya dalam satu baris komentar.
- Hasil yang diterima: status apa pun di bawah 500 (200, 302, 403, 404, 405 boleh).

## D. Test Paket 10 gagal bila `APP_DEBUG=true`

Temuan developer saat Paket 11: mengikuti README (`cp .env.example .env` lalu `php artisan test`) menghasilkan 1 test gagal, karena `.env.example` memuat `APP_DEBUG=true`. CI tidak terpengaruh.

- Test: `tests/Feature/Pages/KebersihanKodeTest.php` baris 29–36, "A. alamat detail pesan FB tidak menampilkan data". Dengan debug menyala, jawaban 405 berupa halaman galat debug yang ikut mencetak potongan kode test itu, sehingga `assertDontSee('Nama Pesan CONTOH')` gagal. Responsnya tetap 405; ini bukan kebocoran data.
- Perbaikan: tambahkan `config(['app.debug' => false]);` di awal test itu. Jangan mengubah pemeriksaan status maupun `assertDontSee`.
- Hapus catatan sementara tentang test ini di README LSP (ditambahkan di Paket 11).
- Test penjaga bagian C juga harus lulus dengan `APP_DEBUG=true` maupun `false`.

## Di luar paket ini

- View yatim `articles.blade.php` dan `dashboard.blade.php` (ditemukan saat Paket 10). Tidak menyebabkan error; akan diputuskan terpisah.
- Menu admin pesan-program yang dikomentari di `resources/views/layouts/admin/sidebar.blade.php` baris 99–100: jangan diubah.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru sesudah Paket 16b di-merge, buat branch `perbaikan/paket-17-rute-tanpa-view`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum dan sesudah, dan catat jumlahnya.
4. Tanpa force push. Test lama tidak boleh dihapus atau dilemahkan.
5. Data uji memakai data CONTOH buatan factory.

## Test wajib

Tambahkan di `tests/Feature/Pages/RuteTanpaViewTest.php`.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `GET /metamassage` | 404; rute bernama `metamassage` tidak ada (`Route::has('metamassage')` = false) |
| 2 | `GET /meta/{link}` iklan CONTOH dan `POST /meta/sukses` | Tetap berjalan seperti sebelumnya |
| 3 | Super-admin `GET /admin/pesan-program/create` | Bukan 500 (404, karena kini dicocokkan ke `show` dengan pesanan bernama `create` yang tidak ada); rute bernama `pesan-program.create` dan `pesan-program.store` tidak ada |
| 4 | Super-admin `POST /admin/pesan-program` | 405; tidak ada baris `pesan_programs` baru |
| 5 | Super-admin membuka daftar, detail, dan ubah pesanan CONTOH; ubah status; hapus; ekspor | Tetap berjalan seperti sebelumnya |
| 6 | Peserta `POST /pesan-program/store` | Tetap berjalan (test Paket pembayaran yang ada tetap lulus) |
| 7 | Penelusuran semua rute GET tanpa parameter, sebagai tamu dan sebagai super-admin (bagian C) | Tidak ada status 500; daftar pengecualian beralasan |
| 8 | `php artisan test` dengan `.env` hasil `cp .env.example .env` (`APP_DEBUG=true`) (bagian D) | Lulus semua, termasuk test Paket 10 bagian A |

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `php artisan test` | Lulus semua; jumlah bertambah |
| 2 | `php artisan route:cache` dan `view:cache` | Berjalan tanpa error |
| 3 | `php artisan route:list \| grep -iE "metamassage\|pesan-program"` | `metamassage` tidak muncul; `pesan-program` tanpa `create`/`store` admin; `pesan.program.store` publik tetap ada |
| 4 | Uji manual: buka satu halaman iklan Meta CONTOH, kirim formulir | Modal sukses tetap tampil |

## Serah terima

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-17.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Tidak ada migrasi dan tidak ada perubahan `.env`.
