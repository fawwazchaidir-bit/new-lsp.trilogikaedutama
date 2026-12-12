# Instruksi Kerja Paket 13: PDF APL-01 dan APL-02

Tanggal: 11 Desember 2026, diperbarui 13 Desember 2026 (keputusan pemilik). Dasar kode: `main` `598d7f30`.

> Rahasia internal. Bagikan hanya ke developer dan admin server yang mengerjakannya.

Paket 13 menindaklanjuti dua laporan pemilik tentang berkas PDF APL-01 (`/admin/downloadPdf/{id}`) dan APL-02 (`/admin/apl-02/{id}/pdf`), ditambah dua temuan audit yang muncul saat memeriksanya. Ukuran: sedang, satu branch, satu migrasi kecil.

Keputusan pemilik (13 Desember 2026):

1. Tanda tangan admin di APL-01 memakai **tanda tangan yang disimpan admin sendiri di menu profil**, bukan gambar tetap.
2. Admin menuliskan tanda tangannya sendiri lewat menu profil, dan itu dianggap sebagai persetujuan untuk dicetak di PDF.

## Ringkasan

| No | Masalah | Status | Tindakan |
| --- | --- | --- | --- |
| A | Kelurahan, kecamatan, kabupaten, dan provinsi di PDF APL-01 tampil sebagai kode angka (mis. `34`) | **Sudah diperbaiki di `main`** (Paket 7, commit `e88913d8`), belum di-deploy | Deploy Fase 2, lalu periksa data |
| B | Pemilik ingin blok Admin (nama dan tanda tangan) di APL-01 dan APL-02 bisa tidak dipakai, secara opsional | Belum ada | Kerjakan di paket ini |
| C | APL-02 memasang tanda tangan Ariska bila asesor yang me-review belum menyimpan tanda tangan | Temuan audit | Wajib diperbaiki di paket ini |
| D | Gambar tanda tangan `public/front/assets/images/ttd-ariska.png` bisa diunduh siapa pun (HTTP 200 di situs live) | Temuan audit | Hapus; diganti tanda tangan admin penyetuju dari profil |
| E | Sistem tidak mencatat admin mana yang menyetujui pendaftaran | Prasyarat D | Migrasi kecil, dikerjakan pertama |

## A. Nama wilayah di PDF APL-01

Penyebab di server: kode yang sedang jalan (Fase 1, `7aec8c4a`) memanggil `$user->refresh()` setelah join tabel wilayah. `refresh()` memuat ulang baris `user_data` dari database, sehingga nama wilayah hasil join tertimpa lagi oleh kode angkanya.

Di `main`, `DataSertifikasiController::downloadPdf` (sekitar baris 146–161) sudah tidak memanggil `refresh()` dan memakai `leftJoin`. Test `tests/Feature/Apl/SignaturePdfTest.php` ("menampilkan nama wilayah dan e-mail peserta di PDF APL-01") menjaganya.

Tidak ada perubahan kode untuk bagian A. Yang harus dikerjakan:

- [ ] Deploy Fase 2 (Paket 7 ikut di dalamnya) sesuai `docs/DEPLOY.md`.
- [ ] Setelah deploy, buka `/admin/downloadPdf/78` dan satu PDF lain; keempat kolom wilayah harus berupa nama.
- [ ] Bila ada kolom wilayah yang **kosong** setelah deploy, berarti kode di `user_data` tidak ada di tabel wilayah. Hitung jumlahnya di server dengan query baca saja (tanpa menampilkan data pribadi):

```sql
SELECT
  SUM(p.id IS NULL) AS provinsi_tak_dikenal,
  SUM(r.id IS NULL) AS kabupaten_tak_dikenal,
  SUM(d.id IS NULL) AS kecamatan_tak_dikenal,
  SUM(v.id IS NULL) AS kalurahan_tak_dikenal
FROM user_data u
LEFT JOIN provinces p ON p.id = u.provinsi
LEFT JOIN regencies r ON r.id = u.kabupaten
LEFT JOIN districts d ON d.id = u.kecamatan
LEFT JOIN villages  v ON v.id = u.kalurahan
WHERE u.provinsi IS NOT NULL;
```

  Bila hasilnya bukan nol, laporkan ke pemilik. Kemungkinan tabel wilayah di server belum lengkap (seeder IndoRegion) atau peserta perlu memperbarui APL-01.

## B. Blok Admin opsional di APL-01 dan APL-02

Keputusan pemilik: blok Admin (judul "Admin", nama admin, dan tanda tangan) bisa tidak dipakai, secara opsional. Rancangan yang dipakai: **pilihan per unduhan**. Admin memilih saat mengunduh, tanpa pengaturan tersimpan dan tanpa migrasi.

### B1. Parameter unduhan

- `DataSertifikasiController::downloadPdf($id)` dan `Apl02ReviewController::pdf(Asesmen $asesmen)` menerima query `blok_admin`. Baca dengan `$request->boolean('blok_admin', true)`; bawaannya **tampil**, supaya tautan lama tetap menghasilkan PDF yang sama.
- Kirim ke view sebagai `$tampilkanAdmin` (boolean).
- Saat `$tampilkanAdmin` bernilai `false`, controller tidak perlu menyiapkan data tanda tangan admin/asesor.

### B2. Tombol unduh

- `resources/views/dataSertifikasi/index.blade.php` baris 90 (tautan `route('sertifikasi.pdf', ...)`): ganti tombol tunggal dengan dua pilihan, misalnya dropdown "PDF" berisi "Dengan blok admin" dan "Tanpa blok admin". Yang kedua memakai `route('sertifikasi.pdf', [$data->data_id, 'blok_admin' => 0])`.
- `resources/views/asesmen/admin/index.blade.php` baris 112 (tautan `route('admin.apl02.pdf', ...)`): pola yang sama.

### B3. Template APL-01: `resources/views/dataSertifikasi/pdf.blade.php`

- Baris 420–436: baris "Catatan" memakai `rowspan="3"` yang berpasangan dengan tiga baris blok Admin. Bungkus dengan `@if ($tampilkanAdmin)`. Pada cabang `@else`, tampilkan satu baris "Catatan" dengan `colspan="3"`, supaya struktur tabel tetap sah dan tidak ada sel kosong bergeser.
- Baris 440 sampai akhir tabel (`{{-- <div class="page-break"></div> ... --}}`) adalah salinan halaman yang sudah dikomentari. Hapus, supaya tidak ada dua versi blok Admin yang harus dijaga.
- Isi blok Admin (baris 423–436) diganti sesuai bagian D: nama dan tanda tangan admin **penyetuju**, dan tanggal persetujuan. Hapus baris nama yang dikomentari (baris 426).

### B4. Template APL-02: `resources/views/asesmen/admin/pdf.blade.php`

- Tabel "Ditinjau oleh Asesor" (baris 203–243) berisi tiga sel: Nama Asesor/Admin, Rekomendasi, serta Tanda Tangan dan Tanggal.
- Saat `$tampilkanAdmin` bernilai `false`: sembunyikan sel Nama Asesor/Admin dan sel Tanda Tangan. Sel **Rekomendasi tetap tampil** dengan `colspan="3"`, beserta tanggal tinjauan, karena itu hasil asesmen, bukan identitas admin.

## C. APL-02 tidak boleh menandatangani atas nama orang lain

Di `resources/views/asesmen/admin/pdf.blade.php`:

- Baris 231–236: bila asesor sudah me-review tetapi belum menyimpan tanda tangan, template memasang `ttd-ariska.png`. Hapus cabang `@else` itu. Kotak tanda tangan dibiarkan kosong.
- Baris 211–215: bila belum ada asesor, nama ditulis "Ariska Hanum Pramesti, S.Si.". Ganti dengan `-`.

Alasan: PDF APL-02 adalah bukti tinjauan. Tanda tangan dan nama harus milik orang yang benar-benar me-review (`asesor_id`).

## D. Tanda tangan admin APL-01 dari menu profil

Blok Admin di APL-01 memuat nama dan tanda tangan **admin yang menyetujui pendaftaran** (kolom `diterima_oleh`, lihat bagian E), bukan admin yang sedang mengunduh dan bukan nama tetap.

1. Di `DataSertifikasiController::downloadPdf`, muat admin penyetuju beserta `userData`-nya. Kirim ke view:
   - `$namaAdmin`: `userData->nama`, atau `name` bila kosong. Bila `diterima_oleh` kosong: `-`.
   - `$ttdAdmin`: tanda tangan dari disk private sebagai data URL base64, dengan cara yang sama seperti `$signatureData` peserta (lihat `App\Support\Signatures`, dipakai `AdminProfileController::updateSignature` dan PDF APL-02). Bila admin belum menyimpan tanda tangan atau filenya hilang: `null`.
   - `$tanggalAdmin`: `diterima_at`. Untuk pendaftaran lama yang tidak punya `diterima_at`, pakai `updated_at` seperti sekarang (baris 188).
2. Di template, tampilkan `$namaAdmin`, gambar `$ttdAdmin` hanya bila tidak kosong, dan `$tanggalAdmin`. Hapus nama "Ariska Hanum Pramesti, S.Si." (baris 427) dan `public_path('front/assets/images/ttd-ariska.png')` (baris 432).
3. Hapus variabel `$adminName` lama dari controller (baris 184 dan 190).
4. Hapus `public/front/assets/images/ttd-ariska.png` dari repo (`git rm`). Tidak ada template yang memakainya lagi setelah bagian C dan D.
5. Beri tahu admin di halaman admin Sertifikasi: bila admin yang login belum menyimpan tanda tangan, tampilkan pesan singkat dengan tautan ke menu profil. PDF tetap bisa diunduh, dengan kotak tanda tangan kosong.

Bila admin mengganti tanda tangannya di menu profil, PDF lama yang diunduh ulang memakai tanda tangan terbaru miliknya. Ini tetap tanda tangan orang yang sama, jadi diterima.

## E. Catat admin yang menyetujui pendaftaran

Tabel `data_sertifikasis` hanya menyimpan `status`. Siapa dan kapan menyetujui tidak tercatat, jadi PDF tidak bisa tahu tanda tangan siapa yang harus dicetak. Kerjakan bagian ini lebih dulu.

1. Migrasi baru (hanya menambah kolom, tanpa mengubah data lama):
   - `diterima_oleh`: foreign key ke `users`, nullable, `nullOnDelete()`;
   - `diterima_at`: timestamp, nullable.
2. Model `DataSertifikasi`: relasi `penyetuju()` (`belongsTo(User::class, 'diterima_oleh')`) dan cast `diterima_at` ke datetime.
3. `DataSertifikasiController::updateStatus`: saat status berubah menjadi `diterima`, isi `diterima_oleh` dengan `auth()->id()` dan `diterima_at` dengan `now()`. Saat status berubah ke nilai lain, kosongkan keduanya. Bila status sudah `diterima` dan disimpan `diterima` lagi, jangan ubah penyetujunya.
4. `GuestController`: di tiga tempat status dikembalikan ke `daftar` (baris 129, 135, dan 256), kosongkan juga `diterima_oleh` dan `diterima_at`. Baris 129 memakai `update()` massal, jadi kedua kolom harus ditulis di array yang sama.
5. Pendaftaran yang disetujui sebelum paket ini tidak punya penyetuju. Nama admin tampil `-` dan kotak tanda tangan kosong. Bila pemilik ingin terisi, admin menyetujui ulang pendaftaran itu; jangan mengisi penyetuju lewat query tanpa keputusan pemilik.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-13-pdf-apl`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum mengubah apa pun (saat ini 180 test lulus).
4. Tanpa force push, setiap perubahan perilaku disertai feature test, tanpa rahasia atau data peserta asli di diff, test, atau deskripsi PR.

## Test wajib

Gunakan pola di `tests/Feature/Apl/SignaturePdfTest.php`: tangkap data view lewat `View::composer`, lalu render view dan periksa isinya.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Admin A menyetujui, admin B mengunduh APL-01 tanpa parameter | Blok Admin tampil dengan nama dan tanda tangan **admin A** |
| 2 | Unduh APL-01 dengan `?blok_admin=0` | HTML render tidak memuat judul "Admin" pada blok tanda tangan, nama admin, maupun gambar tanda tangan admin; baris "Catatan" tetap ada |
| 3 | Unduh APL-02 dengan `?blok_admin=0` | Tidak memuat nama asesor dan gambar tanda tangan asesor; "Rekomendasi" tetap ada |
| 4 | APL-02 yang di-review asesor tanpa tanda tangan tersimpan | Tidak ada gambar tanda tangan sama sekali; tidak ada `ttd-ariska` di HTML |
| 5 | APL-02 tanpa asesor | Nama asesor tampil `-`, bukan nama Ariska |
| 6 | Seluruh repo | `grep -rn "ttd-ariska\|Ariska Hanum" resources app public` tidak menemukan hasil |
| 7 | Admin penyetuju belum menyimpan tanda tangan, atau filenya hilang dari disk private | PDF APL-01 dan APL-02 tetap 200, nama tampil, kotak tanda tangan kosong |
| 8 | Pendaftaran lama tanpa `diterima_oleh` | Nama admin `-`, tanpa gambar tanda tangan, PDF tetap 200 |
| 9 | Status diubah dari `diterima` ke nilai lain, dan peserta mengubah APL-01 | `diterima_oleh` dan `diterima_at` kosong lagi |
| 10 | Peran yang sekarang ditolak (mis. peserta/guest) membuka unduhan dengan `?blok_admin=0` | Tetap 403, seperti tanpa parameter |

Kriteria selesai:

- [ ] 10 test di atas lulus, seluruh suite lulus, CI GitHub di PR hijau.
- [ ] Uji manual dengan data CONTOH: unduh APL-01 dan APL-02 dengan dan tanpa blok admin, buka PDF-nya, pastikan tabel tidak rusak.
- [ ] `public/front/assets/images/ttd-ariska.png` sudah tidak ada di repo.

## Serah terima dan deploy

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-13.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Deploy bersama atau sesudah Fase 2. Uji migrasi bagian E dulu di salinan database MySQL, seperti deploy Fase 1. Setelah deploy: periksa bagian A (nama wilayah), unduh contoh PDF dengan dan tanpa blok admin, dan pastikan `https://lsp.trilogikaedutama.id/front/assets/images/ttd-ariska.png` menjawab 404.
