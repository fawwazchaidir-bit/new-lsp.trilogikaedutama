# Instruksi Kerja Paket 10: Kebersihan Kode LSP

Tanggal: 25 Desember 2026. Dasar kode: `main` `15f9c1c9`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket 10 membuang kode yang tidak lagi dipakai, supaya developer berikutnya tidak tersesat dan tidak ada halaman mati yang bisa dihidupkan tanpa sengaja. Ukuran: kecil, satu branch, tanpa migrasi, tanpa perubahan `.env`. Prioritas rendah, kecuali bagian A yang memperbaiki perilaku.

**Aturan utama paket ini: hanya menghapus yang terbukti tidak dipakai.** Semua daftar di bawah sudah diperiksa terhadap `main` `15f9c1c9`. Sebelum menghapus, cari ulang dengan `git grep` nama class, method, atau view-nya. Bila ternyata ada pemakai, jangan dihapus; catat di draf PR.

## A. `dd()` yang masih aktif

`app/Http/Controllers/FbMessageController.php` baris 74–78, method `show`, memanggil `dd($data)` yang **tidak** dikomentari. Membuka `GET /admin/fbMessage/{id}` menampilkan dump seluruh data pesan Meta beserta iklannya.

Halaman ini tidak dipakai: satu-satunya pemanggil alamat itu adalah tombol hapus di `resources/views/fbMessage/index.blade.php` baris 102, dengan metode `DELETE`.

- Hapus method `show`.
- Di `routes/web.php` baris 154, ubah menjadi `Route::resource('/admin/fbMessage', FbMessageController::class)->except('show');`.
- Test: `GET /admin/fbMessage/{id}` sebagai admin menjawab 404 atau 405, dan hapus pesan tetap berhasil.

## B. Controller tanpa rute

Tujuh controller ini tidak dipakai rute mana pun, dan isinya stub kosong bawaan `make:controller`:

| File | Baris |
| --- | --- |
| `app/Http/Controllers/AsesmenController.php` | 10 |
| `app/Http/Controllers/BaseContentController.php` | 65 |
| `app/Http/Controllers/CareerController.php` | 65 |
| `app/Http/Controllers/DataPekerjaanController.php` | 65 |
| `app/Http/Controllers/NotificationController.php` | 65 |
| `app/Http/Controllers/TagController.php` | 65 |
| `app/Http/Controllers/UserDataController.php` | 65 |

Hapus ketujuhnya. Model dan tabelnya (mis. `Career`, `Tag`, `Notification`, `DataPekerjaan`, `UserData`) **tidak** ikut dihapus: sebagian dipakai di tempat lain, dan tabel tidak boleh dihapus di paket ini.

`app/Http/Controllers/BuktiPersyaratanController.php`: hanya `lihat()` (baris 67) yang dipakai. Hapus tujuh method kosong `index` sampai `destroy` (baris 14–65) beserta `use` yang tidak terpakai lagi.

## C. Method mati di `PageController`

Rute untuk method-method ini sudah dikomentari di `routes/web.php` baris 40–50 dan 71, sesuai keputusan Fase 1 bahwa Program, Artikel, dan Kebijakan cukup di web utama. Method-nya tidak bisa dibuka dari mana pun.

| Method | Baris | View yang dirender |
| --- | --- | --- |
| `contact` | 35 | `contact_us` |
| `list_portofolio` | 40 | `list_portofolio` |
| `show_portofolio` | 45 | `show_portofolio` |
| `programs` | 59 | `guest.category_program` |
| `categoryProgram` | 65 | `guest.category_program` |
| `articles` | 78 | `guest.article-list` |
| `visiMisi` | 100 | `visi_misi` |
| `pesanProgram` | 116 | (mengembalikan angka `404`, bukan respons) |
| `history` | 237 | `history` |
| `edit` | 242 | (JSON, tanpa rute) |
| `update` | 251 | (menulis kolom yang tidak ada di form pesanan) |
| `privacy_policy` | 272 | `guest.privacy-policy` |
| `delivery_policy` | 277 | `delivery-policy` |
| `refund_policy` | 282 | `refund-policy` |

- Hapus keempat belas method itu, beserta baris rute yang dikomentari di `routes/web.php` baris 40–50, 69, 71, dan 196.
- **Jangan** menghapus view `show_portofolio`: view itu juga dipakai `portofolioSlug` (rute `/portofolio/{slug}`) yang masih aktif.
- Hapus `__construct` kosong (baris 22) bila tidak berisi apa pun.

## D. View yang tidak dirender

Setelah bagian C, view berikut tidak dipakai `view()`, `@include`, `@extends`, maupun rute mana pun:

- Dirender hanya oleh method yang dihapus di bagian C: `contact_us`, `list_portofolio`, `guest/category_program`, `guest/article-list`, `visi_misi`, `history`, `guest/privacy-policy`, `delivery-policy`, `refund-policy`.
- Sudah tidak dipakai sebelumnya: `guest/berkas`, `guest/berkas_edit`, `guest/home`, `guest/how-to-register`, `layouts/meta/sukses`, `pay_program`, `pesan_program/edit_pesan_program`, `privacy-policy`, `show_article`, `show_partner`, `show_program`, `welcome`.
- Stub Livewire 4 kosong: `resources/views/components/asesmen/⚡asesmen-form.blade.php`.

Hapus semuanya. Yang **tidak** dihapus walaupun tidak disebut `view()`: komponen Breeze di `resources/views/components/` (dipakai sebagai tag `<x-...>` di halaman login dan profil), `layouts/app`, `layouts/guest`, `layouts/navigation`, `errors/*`, serta `vendor/pagination` dan `vendor/livewire`.

Catatan untuk pemilik: halaman kebijakan privasi, pengiriman, dan pengembalian dana sudah tidak bisa dibuka sejak Fase 1. Bila Midtrans atau merchant mewajibkan halaman kebijakan di domain LSP, beri tahu developer sebelum paket ini di-merge supaya view-nya tidak dihapus.

## E. Sisa di model `PesanProgram`

`app/Models/PesanProgram.php`:

- Baris 29–32, relasi `tags()` ke tabel `pesan_program_tag`. Tabel itu tidak pernah dibuat migrasinya. Hapus relasinya.
- Baris 40 dan seterusnya, `deletePesanProgram()`, memanggil `tags()->detach()` dan akan gagal bila dipanggil. Tidak ada pemanggilnya. Hapus.
- Baris 15, `protected $date = ['deleted_at'];`, salah nama dan tidak berpengaruh. `SoftDeletes` sudah mengatur `deleted_at`. Hapus barisnya.

Relasi `tags()` di model `Article` **tidak** disentuh: tabel `article_tag` ada dan dipakai.

## F. File rusak dan migrasi stub

- Hapus `htaccess` (tanpa titik) di root repo: sintaksnya rusak (`mod_rewrite,c`, `</IdModule>`) dan tidak dibaca Apache. `.htaccess` dengan titik **jangan** disentuh.
- `database/migrations/2026_04_13_150517_add_apl02_fields_to_asesmens_table.php` (kosong) dan `2026_04_16_095740_create_fr_ia_03_tables.php` (membuat tabel `fr_ia_03_tables` yang tidak dipakai) **jangan dihapus**: keduanya sudah tercatat di tabel `migrations` server. Tambahkan komentar satu baris di atas class bahwa migrasi itu tidak terpakai dan dipertahankan karena sudah dijalankan.

## G. Komentar sisa

Hapus baris `dd(...)` yang dikomentari, yaitu 15 baris di `ArticleController`, `PasswordResetLinkController`, `CardController`, `FbAdsController`, `FbMessageController`, `PageController`, `PortofolioController`, `ProfileController`, dan `ProgramController`. Cari dengan `git grep -n "//.*dd("`.

Blok kode lama yang dikomentari boleh dihapus bila jelas usang. Komentar yang menjelaskan alasan atau aturan **jangan** dihapus. Bila ragu, biarkan.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-10-kebersihan`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum mengubah apa pun dan catat jumlahnya.
4. Kerjakan per bagian, satu commit per bagian (A sampai G), supaya mudah ditinjau dan dibatalkan sebagian bila perlu.
5. Tanpa force push. Tidak ada test lama yang boleh dihapus, kecuali test yang khusus menguji kode yang dihapus di paket ini, dan itu harus disebut di draf PR.

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `php artisan test` | Lulus semua; jumlah test sama atau bertambah |
| 2 | `php artisan route:list` dan `route:cache` | Berjalan tanpa error, tidak ada rute yang menunjuk controller atau method yang sudah dihapus |
| 3 | `php artisan view:cache` | Berjalan tanpa error |
| 4 | `git grep` nama setiap class, method, dan view yang dihapus | Tidak ada hasil di `app`, `routes`, `resources`, `tests` |
| 5 | Test baru bagian A | `GET /admin/fbMessage/{id}` tidak menampilkan data; hapus pesan tetap berhasil |
| 6 | Test baru: halaman publik dan admin yang masih aktif | 200 untuk `/`, `/gallery`, `/program/{slug}`, `/portofolio/{slug}`, `/article/{slug}` (data CONTOH), dan menu admin Program, Artikel, Portofolio, Partner, Pesan Program, FB Ads, FB Message |

Uji manual dengan data CONTOH: buka setiap menu di sidebar admin dan halaman publik LSP; tidak boleh ada error 500.

## Serah terima

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-10.md` (folder utama LSP, tidak ikut Git), berisi daftar yang dihapus dan yang sengaja dibiarkan. **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Tidak ada migrasi dan tidak ada perubahan `.env`. Deploy bersama rilis berikutnya.
