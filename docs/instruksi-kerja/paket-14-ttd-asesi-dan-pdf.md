# Instruksi Kerja Paket 14: Tanda Tangan Asesi dan Perapian PDF

Tanggal: 13 Desember 2026. Dasar kode: `main` `b068f4aa`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket 14 memperbaiki masalah lama yang ditemukan saat Paket 13 dikerjakan. Ukuran: sedang, satu branch, satu migrasi kecil.

## Ringkasan

| No | Masalah | Tingkat |
| --- | --- | --- |
| A | PDF APL-02 memuat tanda tangan asesi walaupun APL-02 belum dikirim | Tinggi |
| B | Bila admin atau asesor menyimpan formulir APL-02 peserta, peserta langsung tercatat setuju | Tinggi |
| C | Kolom "Tidak Ada" di PDF APL-01 tampil `?`, dan tidak ditandai untuk dokumen yang tercatat tetapi filenya belum diunggah | Sedang |
| D | Tanggal tanda tangan di PDF berbahasa Inggris (mis. "13 December 2026") | Rendah |

A dan B menyangkut keabsahan dokumen: PDF bisa menyatakan peserta setuju, padahal peserta belum menyetujui apa pun.

### Keputusan pemilik (13 Desember 2026)

1. Admin dan asesor **boleh** mengisi APL-02 untuk peserta.
2. Persetujuan peserta punya **dua cara**, dipilih staf per peserta:
   - **Konfirmasi peserta**: isian staf menjadi draf. Peserta login, memeriksa, lalu mengirim. Baru setelah itu peserta tercatat setuju.
   - **Persetujuan di kertas**: staf menyatakan peserta sudah menandatangani berkas fisik. Review bisa langsung berjalan, dan nama staf yang menyatakannya dicatat.

Prinsip yang tidak boleh dilanggar: `tgl_asesi_setuju` hanya diisi oleh peserta yang bersangkutan, dan gambar tanda tangan peserta hanya tercetak bila ia sendiri yang mengirim.

## A. Tanda tangan asesi hanya bila APL-02 sudah dikirim

File: `resources/views/asesmen/admin/pdf.blade.php`, tabel "Signatures" (baris 181–201).

Sekarang gambar tanda tangan tampil bila `$signatureData` tidak kosong (baris 195). Isinya diambil dari tanda tangan APL-01, jadi selalu ada walaupun APL-02 belum disentuh. Tanggalnya tampil `-`, tetapi tanda tangannya tercetak.

- Tampilkan gambar hanya bila `$asesmen->tgl_asesi_setuju` terisi **dan** `$signatureData` tidak kosong. Polanya sama dengan blok asesor di tabel berikutnya.
- Persetujuan di kertas (bagian B): **jangan** cetak gambar tanda tangan. Tulis "Ditandatangani pada berkas fisik" di kotaknya, dan pakai tanggal tanda tangan di kertas.
- Belum ada persetujuan: kotak kosong dan tanggal `-`.
- Nama asesi selalu tampil.

PDF APL-01 tidak perlu diubah: tanda tangan pemohon di sana sudah dibatasi status `diterima`.

## B. Staf boleh mengisi, peserta tetap yang menyetujui

Sekarang `AsesmenForm::simpan()` (baris 48) bisa dipakai staf dan selalu mengisi `tgl_asesi_setuju` dengan `now()` (baris 92), siapa pun yang menyimpan.

### B1. Migrasi dan model

Tabel `asesmens`, hanya menambah kolom nullable:

| Kolom | Isi |
| --- | --- |
| `kertas_tanggal` (date) | Tanggal peserta menandatangani berkas fisik. Terisi = persetujuan di kertas |
| `kertas_dicatat_oleh` (FK `users`, `nullOnDelete`) | Staf yang menyatakannya |
| `kertas_dicatat_at` (timestamp) | Kapan dinyatakan |

Di model `Asesmen`: cast kolom tanggal, relasi `pencatatKertas()`, method `sudahDisetujuiAsesi()` (benar bila `tgl_asesi_setuju` **atau** `kertas_tanggal` terisi), dan query scope dengan aturan yang sama. Semua tempat di B4 memakai keduanya; jangan menulis ulang syaratnya di banyak tempat.

Jangan mengubah data lama. Tidak ada catatan siapa yang dulu menyimpan, jadi `tgl_asesi_setuju` yang sudah ada dibiarkan.

### B2. Tiga tindakan simpan di `app/Livewire/Asesmen/AsesmenForm.php`

Buat tiga method terpisah yang memakai bersama validasi, pemeriksaan KUK, transaksi, dan kunci baris yang sekarang ada di `simpan()`. Peran ditentukan **di server** dengan membandingkan `user_id` asesmen dan pengguna yang login, bukan dari nilai kiriman browser.

| Method | Yang boleh | Akibat |
| --- | --- | --- |
| `simpan` | Hanya peserta pemilik | Seperti sekarang: `tgl_asesi_setuju = now()`. Ketiga kolom `kertas_*` dikosongkan, karena persetujuan langsung menggantikannya |
| `simpanDraf` | Hanya staf (`super-admin`, `admin`, `asesor`) yang bukan pemilik | Jawaban tersimpan. Bila ada jawaban atau bukti yang **berubah**, semua persetujuan sebelumnya dikosongkan. Bila tidak ada yang berubah, persetujuan dibiarkan |
| `simpanKertas` | Sama dengan `simpanDraf` | Jawaban tersimpan, ketiga kolom `kertas_*` diisi, `tgl_asesi_setuju` dikosongkan |

- Peran yang salah memanggil method: `abort(403)`.
- `simpanKertas` mewajibkan tanggal tanda tangan (tanggal sah, tidak setelah hari ini) dan centang pernyataan "Peserta sudah menandatangani APL-02 pada berkas fisik".
- `simpanKertas` ditolak dengan pesan jelas bila peserta sudah mengirim sendiri dan staf tidak mengubah jawaban apa pun. Persetujuan langsung dari peserta lebih kuat dan tidak boleh hilang tanpa alasan.
- Asesmen yang sudah di-review asesor tetap terkunci untuk semua tindakan.
- Untuk mengetahui ada perubahan, pakai hasil `updateOrCreate` (`wasRecentlyCreated` atau `wasChanged()`), bukan membandingkan kiriman browser.

### B3. Tampilan formulir `resources/views/livewire/asesmen/asesmen-form.blade.php`

- Staf: keterangan "Anda mengisi APL-02 milik {nama peserta}", tombol **Simpan draf untuk peserta**, dan bagian **Persetujuan di kertas** (tanggal, pernyataan, tombol simpan). Tombol "Simpan & Kirim APL-02" (baris 137) tidak tampil.
- Peserta yang jawabannya sudah terisi tetapi belum ada persetujuan: keterangan "Formulir ini sudah diisikan petugas. Periksa setiap jawaban, ubah bila perlu, lalu kirim." Tombolnya tetap "Simpan & Kirim APL-02".
- Bila persetujuan di kertas sudah dicatat, peserta melihat keterangan dan tanggalnya, dan masih bisa mengirim sendiri selama belum di-review.

### B4. Semua tempat yang membaca persetujuan

| File | Baris | Perubahan |
| --- | --- | --- |
| `app/Http/Controllers/Apl02ReviewController.php` | 46–54 | Filter "Sudah Submit" dan "Belum Submit" memakai scope. Syarat "atau" harus dikelompokkan, supaya tidak merusak filter pencarian dan hasil |
| `app/Http/Controllers/Apl02ReviewController.php` | 113 | Review diizinkan bila `sudahDisetujuiAsesi()` |
| `resources/views/asesmen/admin/index.blade.php` | 92–97 | Tiga keadaan: "Sudah Submit", "Persetujuan di kertas" beserta tanggalnya, "Belum Submit" |
| `resources/views/asesmen/admin/show.blade.php` | 34, 124–130 | Sama, ditambah nama staf yang menyatakan. Baris 126 memanggil `->format()` pada `tgl_asesi_setuju`, yang kosong untuk persetujuan di kertas, jadi akan error 500 bila tidak disesuaikan |
| `resources/views/asesmen/admin/pdf.blade.php` | 188–199 | Lihat bagian A |

### B5. Jalan masuk untuk staf

Data `asesmens` sekarang hanya dibuat saat **peserta** membuka menu APL-02 (`DashboardController::apl02Peserta`, baris 47). Untuk peserta yang belum pernah login, staf tidak punya formulir untuk diisi. Tautan staf ke formulir juga belum ada.

1. Halaman detail review (`asesmen/admin/show.blade.php`): tombol **Isi APL-02** ke `route('asesmen.apl02', ...)`, hanya bila belum di-review.
2. Halaman daftar review (`asesmen/admin/index.blade.php`): bagian "Peserta diterima yang belum punya APL-02", berisi pendaftaran berstatus `diterima` yang belum punya asesmen untuk skema yang sama, dengan tombol **Isi APL-02**.
3. Tombol itu mengirim `POST` ke rute baru di grup `role:super-admin|admin|asesor` (`routes/web.php` baris 122–136), berdasarkan ID pendaftaran. Server memeriksa statusnya masih `diterima`, memakai `firstOrCreate` dengan kunci dan nilai bawaan yang sama seperti `DashboardController`, lalu membuka formulirnya.
4. Asesor tidak punya akses ke menu Data Sertifikasi dan itu tidak berubah. Di daftar ini cukup tampilkan nama peserta dan skema, tanpa NIK atau data diri lain.

## C. Kolom "Tidak Ada" di PDF APL-01

### C1. Tanda yang tampil sebagai `?`

File: `resources/views/dataSertifikasi/pdf.blade.php` baris 382–386.

Karakter `✓` tidak tersedia di font Arial/Helvetica bawaan dompdf, sehingga tercetak `?`. Ganti dengan kotak centang seperti dua kolom di sebelahnya:

```blade
<td style="text-align: center">
    <input type="checkbox" {{ $doc['status'] === 'tidak_ada' ? 'checked' : '' }} disabled>
</td>
```

Sudah dicoba dengan dompdf yang terpasang: `✓` dengan Arial tercetak `?`, sedangkan `<input type="checkbox" checked>` tercetak sebagai kotak tercentang. Tidak perlu menambah font.

### C2. Dokumen tanpa file tidak ditandai

File: `app/Http/Controllers/DataSertifikasiController.php`, `downloadPdf` baris 184–191.

Status `tidak_ada` hanya diberikan bila barisnya tidak ada. Padahal `GuestController` (baris 199–203) membuat baris dengan `path` kosong dan status `pending` bila peserta menyimpan formulir tanpa mengunggah file. Akibatnya ketiga kolom di PDF kosong.

- Beri status `tidak_ada` juga bila `path` kosong **dan** admin belum memutuskan (statusnya bukan `memenuhi_syarat` atau `tidak_memenuhi_syarat`).
- Keputusan admin selalu menang. Modal dokumen menyediakan tombol keputusan walaupun filenya kosong, misalnya untuk berkas fisik yang diserahkan langsung, jadi keputusan itu harus tetap tercetak.
- `getUserDocuments` dan modal dokumen tidak perlu diubah: layar itu sudah memakai penanda `exists` dan menulis "Belum diupload".
- Jangan mengubah data di tabel `bukti_persyaratans`.

Dokumen yang filenya ada tetapi belum diperiksa admin (`pending`) tetap tanpa tanda di ketiga kolom. Itu benar, karena belum ada keputusan.

## D. Tanggal PDF berbahasa Indonesia

`config/app.php` memakai locale `en`, jadi nama bulan mengikuti bahasa Inggris. Tetapkan locale di tiap tanggal PDF. **Jangan** mengubah locale aplikasi: itu ikut mengubah pesan validasi dan halaman lain, di luar lingkup paket ini.

| File | Baris | Tanggal |
| --- | --- | --- |
| `app/Http/Controllers/DataSertifikasiController.php` | 194 | tanggal pemohon (`$createdAt`) |
| `app/Http/Controllers/DataSertifikasiController.php` | 204 | tanggal admin (`$tanggalAdmin`) |
| `resources/views/asesmen/admin/pdf.blade.php` | 190 | tanggal asesi |
| `resources/views/asesmen/admin/pdf.blade.php` | 231 dan 244 | tanggal asesor (tanpa dan dengan blok admin) |

- Pakai `->locale('id')->isoFormat('DD MMMM YYYY')`, sama seperti tanggal lahir di `resources/views/dataSertifikasi/pdf.blade.php` baris 140.
- Buat satu helper kecil (mis. di `app/Support`) yang menerima tanggal atau `null` dan mengembalikan `-` bila kosong, lalu pakai di semua tempat di atas dan di tanggal lahir.
- Baris 194 sekarang memakai **tanggal hari ini** bila `created_at` kosong, dan baris 140 juga menghasilkan tanggal hari ini bila tanggal lahir kosong. Keduanya harus menjadi `-`: dokumen tidak boleh memuat tanggal karangan.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-14-ttd-asesi`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Kerjakan berurutan: B1, B2, B4 dan A, B3, B5, lalu C dan D. Jalankan `php artisan test` sebelum mengubah apa pun (saat ini 195 test lulus).
4. Tanpa force push, setiap perubahan perilaku disertai feature test, tanpa rahasia atau data peserta asli di diff, test, atau deskripsi PR.

## Test wajib

Pakai pola `htmlPdf()` di `tests/Feature/Apl/PdfBlokAdminTest.php` untuk memeriksa isi PDF, dan `Livewire::test` seperti di `tests/Feature/Apl/Apl02Test.php`.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | PDF APL-02, peserta punya tanda tangan, belum ada persetujuan | Gambar tanda tangan asesi tidak ada, tanggal `-`, nama asesi tetap tampil |
| 2 | PDF APL-02 setelah peserta mengirim | Gambar tanda tangan dan tanggal asesi tampil |
| 3 | PDF APL-02 dengan persetujuan di kertas | Tanpa gambar tanda tangan asesi; memuat "Ditandatangani pada berkas fisik" dan tanggal kertas |
| 4 | Staf memanggil `simpan`; peserta memanggil `simpanDraf` atau `simpanKertas`; peserta lain memanggil ketiganya | 403, tidak ada data yang berubah |
| 5 | Staf (`admin`, `asesor`, `super-admin`) menyimpan draf | Jawaban tersimpan, `tgl_asesi_setuju` tetap kosong, review ditolak |
| 6 | Peserta membuka draf dari staf lalu mengirim | Keterangan tampil, `tgl_asesi_setuju` terisi, review diizinkan |
| 7 | Staf menyimpan draf setelah peserta setuju | Ada jawaban berubah: persetujuan dikosongkan. Tidak ada yang berubah: persetujuan tetap |
| 8 | Persetujuan di kertas | Tanpa tanggal, tanpa pernyataan, atau tanggal besok: ditolak. Lengkap: kolom `kertas_*` terisi dengan staf yang login, `tgl_asesi_setuju` kosong, review diizinkan, halaman daftar dan detail 200 |
| 9 | Persetujuan di kertas setelah peserta mengirim sendiri, tanpa perubahan jawaban | Ditolak, `tgl_asesi_setuju` tetap |
| 10 | Peserta mengirim setelah persetujuan di kertas | `tgl_asesi_setuju` terisi, kolom `kertas_*` kosong |
| 11 | Ketiga tindakan simpan setelah asesor me-review | Ditolak, data tidak berubah |
| 12 | Filter "Sudah Submit" dan "Belum Submit", digabung dengan pencarian nama | Persetujuan di kertas masuk "Sudah Submit"; peserta yang tidak cocok dengan pencarian tidak muncul |
| 13 | Staf membuka APL-02 untuk peserta diterima yang belum punya asesmen | Satu asesmen dibuat; diulang tidak menambah baris. Pendaftaran yang belum diterima ditolak. Peserta yang memanggil rute ini mendapat 403 |
| 14 | PDF APL-01, dokumen tanpa baris | Kotak "Tidak Ada" tercentang; HTML tidak memuat `✓` |
| 15 | PDF APL-01, baris ada tetapi `path` kosong | Status `pending`: hanya "Tidak Ada" tercentang. Status `memenuhi_syarat` atau `tidak_memenuhi_syarat`: kolom keputusan itu yang tercentang, bukan "Tidak Ada" |
| 16 | PDF APL-01, file ada dengan status `pending`, `memenuhi_syarat`, dan `tidak_memenuhi_syarat` | Kotak "Tidak Ada" tidak tercentang; kolom lain sesuai status |
| 17 | Tanggal bulan Desember, Maret, dan Januari di PDF APL-01 dan APL-02, dengan dan tanpa blok admin | "Desember", "Maret", "Januari"; tidak ada nama bulan Inggris |
| 18 | Tanggal kosong | `-`, bukan tanggal hari ini |

Test lama yang perlu disesuaikan: `tests/Feature/Apl/PdfBlokAdminTest.php` baris 120, 121, 140, 144, dan 211 mengharapkan nama bulan Inggris (`February`, `March`, `January`). Ganti nama bulannya saja, jangan melemahkan pemeriksaannya.

Kriteria selesai:

- [ ] 18 test di atas lulus, seluruh suite lulus, CI GitHub di PR hijau.
- [ ] Uji manual dengan data CONTOH: jalankan kedua cara persetujuan dari awal sampai review, lalu buka PDF APL-01 dan APL-02 hasil unduhan, pastikan kotak centang tercetak (bukan `?`) dan tanggal berbahasa Indonesia. Test HTML tidak bisa membuktikan bentuk huruf di PDF.

## Di luar lingkup

Jangan dikerjakan di paket ini, cukup dicatat: peserta bisa mengirim APL-02 walaupun sebagian KUK belum dijawab, karena KUK kosong dilewati tanpa peringatan (`AsesmenForm::simpan` baris 80–87). Hal yang sama berlaku untuk isian staf.

## Serah terima dan deploy

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-14.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Deploy bersama atau sesudah Paket 13. Uji migrasi B1 dulu di salinan database MySQL. Tidak ada perubahan `.env`.
- Setelah deploy: unduh satu PDF APL-02 yang belum dikirim peserta; kotak tanda tangan asesi harus kosong.
