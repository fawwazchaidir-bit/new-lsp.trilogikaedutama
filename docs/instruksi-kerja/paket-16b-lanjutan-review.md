# Instruksi Kerja Paket 16b: Lanjutan Pengaman Review APL-02 dan FR.IA

Tanggal: 25 Desember 2026. Dasar kode: `main` `55071f4c` (Paket 16 sudah di-merge lewat PR #23).

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket kecil, satu branch, tanpa migrasi, tanpa perubahan `.env`. Kerjakan **sesudah Paket 10** di-merge.

## Keputusan pemilik (25 Desember 2026)

| No | Keputusan |
| --- | --- |
| K3 | Sesudah review ditolak, **hanya catatan asesor** yang dikembalikan ke formulir. Pilihan hasil (kompeten atau belum kompeten) harus dipilih ulang |
| K4 | Staf yang juga pemilik asesmen (peserta skema itu) **tidak boleh** me-review APL-02 miliknya sendiri, dan tidak boleh mengisi FR.IA.01 atau FR.IA.03 untuk asesmen miliknya sendiri |
| K5 | FR.IA.01 dan FR.IA.03 **ditolak** bila pendaftaran tidak lagi berstatus `diterima`, sama seperti APL-02 di Paket 16 |

Keputusan K2 dari Paket 16 tetap berlaku: asesor **boleh** menilai APL-02 peserta lain yang ia isikan sendiri. K4 hanya menyangkut asesmen milik staf itu sendiri.

Status pendaftaran yang ada di kode: `daftar`, `diterima`, `tidak diterima` (`DataSertifikasi::STATUSES`).

## A. Pilihan hasil tidak ikut kembali (K3)

`app/Http/Controllers/Apl02ReviewController.php` baris 178: `->withInput($request->only('hasil_asesmen', 'catatan_asesor'))`.

- Ubah menjadi `->withInput($request->only('catatan_asesor'))`.
- Di `resources/views/asesmen/admin/show.blade.php`, pilihan hasil memakai `old('hasil_asesmen', $asesmen->hasil_asesmen)`. Sesudah penolakan, `old()` kosong, jadi pilihan kembali ke nilai yang tersimpan: kosong untuk review pertama, atau hasil review terakhir yang sah. Itu benar, jangan diubah.
- Penolakan validasi Laravel (misalnya `sidik` kosong) juga mengembalikan semua isian lewat `withInput()` bawaan. Kecualikan `hasil_asesmen` dengan menangkap `ValidationException` di `review()`, atau dengan memvalidasi lewat `Validator::make` lalu mengarahkan kembali sendiri. Pesannya tetap sama.

## B. Staf tidak menilai asesmennya sendiri (K4)

1. Tambahkan di `app/Models/Asesmen.php` method `milik(User|int $user): bool` yang membandingkan `user_id`. Bila sudah ada pemeriksaan serupa (`AsesmenForm::milikSendiri`), pakai method model ini di sana juga.
2. `Apl02ReviewController::review()`: di dalam transaksi, sebelum pemeriksaan lain, tolak bila `$terkunci->milik(auth()->user())`. Pesannya: "Anda tidak dapat me-review APL-02 milik Anda sendiri."
3. `show()`: kirim `$asesmenSendiri` ke view. Bila benar, tampilkan peringatan, dan matikan formulir review serta tombol FR.IA.01 dan FR.IA.03 (baris 44–49). Halaman dan PDF tetap boleh dibuka.
4. `Admin/FrIa01Controller` dan `Admin/FrIa03Controller`, method `create` dan `store`: tolak bila asesmen milik pengguna yang login. `create` mengarahkan ke `admin.apl02.show` dengan `error`. `store` ditolak tanpa menyimpan apa pun.

## C. FR.IA ditolak bila pendaftaran tidak lagi diterima (K5)

1. `FrIa01Controller::store()` (baris 31) dan `FrIa03Controller::store()` (baris 41): tolak bila `! $asesmen->pendaftaranMasihDiterima()`. Pesannya: "Pendaftaran peserta ini tidak lagi berstatus diterima. FR.IA tidak dapat disimpan." Isian dikembalikan dengan `withInput()`.
2. Pemeriksaan dilakukan di dalam transaksi dengan baris `Asesmen` yang dikunci (`lockForUpdate`), sama seperti `review()`. `FrIa01Controller::store()` sudah memakai `DB::transaction` (baris 58), jadi pindahkan pemeriksaan ke dalamnya. `FrIa03Controller::store()` belum memakai transaksi: bungkus `updateOrCreate` dan penyimpanan jawabannya dalam satu `DB::transaction`.
3. `create` tetap boleh dibuka untuk melihat isian lama. Tampilkan peringatan dan matikan tombol simpan bila pendaftaran tidak lagi diterima.
4. Di `show.blade.php`, tombol FR.IA.01 dan FR.IA.03 tetap tampil sebagai tautan untuk melihat, dengan keterangan "hanya lihat" bila pendaftaran tidak lagi diterima.

## Di luar paket ini

- Penjagaan halaman usang untuk FR.IA. Bila diperlukan, pemilik akan memutuskannya terpisah.
- Siapa yang boleh mengubah review atau FR.IA yang sudah ada tidak diubah.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru sesudah Paket 10 di-merge, buat branch `perbaikan/paket-16b-lanjutan-review`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum dan sesudah, dan catat jumlahnya.
4. Tanpa force push. Test lama tidak boleh dihapus atau dilemahkan. Bila test Paket 16 nomor 6 memeriksa bahwa `hasil_asesmen` ikut kembali, ubah hanya bagian itu sesuai K3, dan sebutkan di draf PR.
5. Data uji memakai data CONTOH buatan factory.

## Test wajib

Tambahkan di `tests/Feature/Apl/PengamanReviewLanjutanTest.php`. Untuk K5, jalankan dengan dataset `daftar` dan `tidak diterima`.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Review ditolak karena halaman usang | `old('hasil_asesmen')` kosong; `old('catatan_asesor')` berisi catatan yang diketik |
| 2 | Review ditolak karena pendaftaran tidak lagi diterima | Sama seperti nomor 1 |
| 3 | Review tanpa `sidik` (penolakan validasi) | `hasil_asesmen` tidak ikut kembali; catatan ikut kembali |
| 4 | Staf yang juga peserta me-review APL-02 miliknya sendiri, untuk peran asesor, admin, dan super-admin | Ditolak; tidak ada kolom review yang berubah |
| 5 | Staf yang juga peserta membuka halaman review miliknya sendiri | 200; peringatan tampil; formulir review dan tombol FR.IA mati |
| 6 | Staf yang juga peserta membuka atau menyimpan FR.IA.01 dan FR.IA.03 miliknya sendiri | `create` diarahkan dengan error; `store` ditolak tanpa menyimpan |
| 7 | Asesor me-review APL-02 peserta lain yang drafnya ia isikan (K2) | Tetap berhasil |
| 8 | Simpan FR.IA.01 untuk pendaftaran yang tidak lagi diterima | Ditolak; tidak ada baris `fr_ia_01s` atau `fr_ia_01_details` baru atau berubah |
| 9 | Simpan FR.IA.03 untuk pendaftaran yang tidak lagi diterima | Ditolak; tidak ada baris FR.IA.03 baru atau berubah |
| 10 | Buka FR.IA.01 dan FR.IA.03 untuk pendaftaran yang tidak lagi diterima | 200; peringatan tampil; tombol simpan mati |
| 11 | Simpan FR.IA.01 dan FR.IA.03 untuk pendaftaran yang diterima oleh asesor yang bukan pemilik | Tetap berhasil |

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `php artisan test` | Lulus semua; jumlah bertambah |
| 2 | `php artisan route:cache` dan `view:cache` | Berjalan tanpa error |
| 3 | Uji manual dengan data CONTOH | Akun asesor yang juga terdaftar sebagai peserta tidak bisa me-review atau mengisi FR.IA miliknya sendiri; FR.IA pendaftaran "tidak diterima" tidak bisa disimpan; review yang ditolak tidak menyisakan pilihan hasil |

## Serah terima

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-16b.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Tidak ada migrasi dan tidak ada perubahan `.env`.
