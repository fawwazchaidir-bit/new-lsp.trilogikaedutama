# Instruksi Kerja Paket 13: PDF APL-01 dan APL-02

Tanggal: 11 Desember 2026. Dasar kode: `main` `598d7f30`.

> Rahasia internal. Bagikan hanya ke developer dan admin server yang mengerjakannya.

Paket 13 menindaklanjuti dua laporan pemilik tentang berkas PDF APL-01 (`/admin/downloadPdf/{id}`) dan APL-02 (`/admin/apl-02/{id}/pdf`), ditambah dua temuan audit yang muncul saat memeriksanya. Ukuran: kecil sampai sedang, satu branch, tanpa migrasi.

## Ringkasan

| No | Masalah | Status | Tindakan |
| --- | --- | --- | --- |
| A | Kelurahan, kecamatan, kabupaten, dan provinsi di PDF APL-01 tampil sebagai kode angka (mis. `34`) | **Sudah diperbaiki di `main`** (Paket 7, commit `e88913d8`), belum di-deploy | Deploy Fase 2, lalu periksa data |
| B | Pemilik ingin blok Admin (nama dan tanda tangan) di APL-01 dan APL-02 bisa tidak dipakai, secara opsional | Belum ada | Kerjakan di paket ini |
| C | APL-02 memasang tanda tangan Ariska bila asesor yang me-review belum menyimpan tanda tangan | Temuan audit | Wajib diperbaiki di paket ini |
| D | Gambar tanda tangan `public/front/assets/images/ttd-ariska.png` bisa diunduh siapa pun (HTTP 200 di situs live) | Temuan audit | Wajib diperbaiki di paket ini |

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
- Variabel `$adminName` dikirim controller (baris 184 dan 190) tetapi tidak dipakai karena barisnya dikomentari (baris 426). Hapus dari controller bila nama admin tetap mengikuti bagian D di bawah.

### B4. Template APL-02: `resources/views/asesmen/admin/pdf.blade.php`

- Tabel "Ditinjau oleh Asesor" (baris 203–243) berisi tiga sel: Nama Asesor/Admin, Rekomendasi, serta Tanda Tangan dan Tanggal.
- Saat `$tampilkanAdmin` bernilai `false`: sembunyikan sel Nama Asesor/Admin dan sel Tanda Tangan. Sel **Rekomendasi tetap tampil** dengan `colspan="3"`, beserta tanggal tinjauan, karena itu hasil asesmen, bukan identitas admin.

## C. APL-02 tidak boleh menandatangani atas nama orang lain

Di `resources/views/asesmen/admin/pdf.blade.php`:

- Baris 231–236: bila asesor sudah me-review tetapi belum menyimpan tanda tangan, template memasang `ttd-ariska.png`. Hapus cabang `@else` itu. Kotak tanda tangan dibiarkan kosong.
- Baris 211–215: bila belum ada asesor, nama ditulis "Ariska Hanum Pramesti, S.Si.". Ganti dengan `-`.

Alasan: PDF APL-02 adalah bukti tinjauan. Tanda tangan dan nama harus milik orang yang benar-benar me-review (`asesor_id`).

## D. Tanda tangan statis tidak boleh berada di folder publik

`public/front/assets/images/ttd-ariska.png` bisa diunduh siapa pun lewat `https://lsp.trilogikaedutama.id/front/assets/images/ttd-ariska.png`. Gambar tanda tangan pribadi di folder publik bisa disalahgunakan untuk memalsukan dokumen.

Keputusan yang perlu dari pemilik sebelum dikerjakan (tulis jawabannya di deskripsi PR):

1. Apakah blok Admin APL-01 tetap atas nama Ariska Hanum Pramesti, S.Si. dengan gambar tanda tangan tetap? Atau memakai tanda tangan yang disimpan admin lewat menu profil (`AdminProfileController::updateSignature`, sudah ada di disk private)?
2. Apakah pemilik tanda tangan sudah setuju tanda tangannya dicetak otomatis?

Langkah teknis, apa pun jawabannya:

- [ ] Hapus `public/front/assets/images/ttd-ariska.png` dari repo (`git rm`).
- [ ] Bila tanda tangan tetap dipakai: simpan di disk private (mis. `storage/app/private/signatures/ttd-admin-lsp.png`, tidak ikut Git), baca di controller lalu kirim ke view sebagai data URL base64, seperti `signatureData` peserta. Kedua template berhenti memakai `public_path('front/assets/images/ttd-ariska.png')`.
- [ ] Bila file tidak ada di server, blok tanda tangan kosong; PDF tetap terbuat (jangan error 500).
- [ ] Saat deploy, admin server menyalin gambar ke lokasi private di folder aplikasi yang baru, lalu **menghapus** salinan lama di `public/front/assets/images/` pada folder aplikasi lama (`~/lsp-lama-*`) dan memastikan URL publiknya menjawab 404.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-13-pdf-apl`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum mengubah apa pun (saat ini 180 test lulus).
4. Tanpa force push, setiap perubahan perilaku disertai feature test, tanpa rahasia atau data peserta asli di diff, test, atau deskripsi PR.

## Test wajib

Gunakan pola di `tests/Feature/Apl/SignaturePdfTest.php`: tangkap data view lewat `View::composer`, lalu render view dan periksa isinya.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Unduh APL-01 tanpa parameter | `$tampilkanAdmin` bernilai `true`; blok Admin tampil (perilaku lama terjaga) |
| 2 | Unduh APL-01 dengan `?blok_admin=0` | HTML render tidak memuat judul "Admin" pada blok tanda tangan, nama admin, maupun gambar tanda tangan admin; baris "Catatan" tetap ada |
| 3 | Unduh APL-02 dengan `?blok_admin=0` | Tidak memuat nama asesor dan gambar tanda tangan asesor; "Rekomendasi" tetap ada |
| 4 | APL-02 yang di-review asesor tanpa tanda tangan tersimpan | Tidak ada gambar tanda tangan sama sekali; tidak ada `ttd-ariska` di HTML |
| 5 | APL-02 tanpa asesor | Nama asesor tampil `-`, bukan nama Ariska |
| 6 | Seluruh repo | `grep -rn "ttd-ariska\|Ariska Hanum" resources app` tidak menemukan hasil (kecuali bila pemilik memilih tetap memakai nama itu, dan nama diambil dari konfigurasi, bukan template) |
| 7 | Gambar tanda tangan admin tidak ada di disk private | PDF APL-01 dan APL-02 tetap 200, kotak tanda tangan kosong |
| 8 | Peran yang sekarang ditolak (mis. peserta/guest) membuka unduhan dengan `?blok_admin=0` | Tetap 403, seperti tanpa parameter |

Kriteria selesai:

- [ ] 8 test di atas lulus, seluruh suite lulus, CI GitHub di PR hijau.
- [ ] Uji manual dengan data CONTOH: unduh APL-01 dan APL-02 dengan dan tanpa blok admin, buka PDF-nya, pastikan tabel tidak rusak.
- [ ] `public/front/assets/images/ttd-ariska.png` sudah tidak ada di repo.

## Serah terima dan deploy

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-13.md` (folder utama LSP, tidak ikut Git), berisi jawaban keputusan bagian D. **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Deploy bersama atau sesudah Fase 2. Setelah deploy: periksa bagian A (nama wilayah), unduh contoh PDF dengan dan tanpa blok admin, dan pastikan `https://lsp.trilogikaedutama.id/front/assets/images/ttd-ariska.png` menjawab 404.
