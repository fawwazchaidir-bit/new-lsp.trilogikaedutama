# Instruksi Kerja Paket 14: Tanda Tangan Asesi dan Perapian PDF

Tanggal: 13 Desember 2026. Dasar kode: `main` `b068f4aa`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket 14 memperbaiki masalah lama yang ditemukan saat Paket 13 dikerjakan. Ukuran: kecil, satu branch, tanpa migrasi.

## Ringkasan

| No | Masalah | Tingkat |
| --- | --- | --- |
| A | PDF APL-02 memuat tanda tangan asesi walaupun APL-02 belum dikirim | Tinggi |
| B | Bila admin atau asesor menyimpan formulir APL-02 peserta, tanggal persetujuan asesi ikut terisi | Tinggi |
| C | Kolom "Tidak Ada" di PDF APL-01 tampil `?`, dan tidak ditandai untuk dokumen yang tercatat tetapi filenya belum diunggah | Sedang |
| D | Tanggal tanda tangan di PDF berbahasa Inggris (mis. "13 December 2026") | Rendah |

A dan B menyangkut keabsahan dokumen: PDF bisa menyatakan peserta setuju, padahal peserta belum menyetujui apa pun.

### Yang perlu diputuskan pemilik

**Bolehkah admin atau asesor mengisi APL-02 atas nama peserta?** Pemilik belum menjawab. Instruksi ini memakai **ASUMSI: tidak boleh**, staf hanya bisa melihat. Alasannya, APL-02 adalah asesmen mandiri peserta, dan tidak ada tautan di menu admin yang membuka formulir ini (staf hanya bisa masuk dengan mengetik alamatnya).

Konfirmasikan asumsi ini ke pemilik sebelum mengerjakan bagian B. Bagian A, C, dan D tidak bergantung pada jawabannya.

## A. Tanda tangan asesi hanya bila APL-02 sudah dikirim

File: `resources/views/asesmen/admin/pdf.blade.php`, tabel "Signatures" (baris 181–201).

Sekarang gambar tanda tangan tampil bila `$signatureData` tidak kosong (baris 195). Isinya diambil dari tanda tangan APL-01, jadi selalu ada walaupun APL-02 belum disentuh. Tanggalnya tampil `-`, tetapi tanda tangannya tercetak.

- Tampilkan gambar hanya bila `$asesmen->tgl_asesi_setuju` terisi **dan** `$signatureData` tidak kosong. Polanya sama dengan blok asesor di tabel berikutnya.
- Nama asesi tetap tampil. Kotak tanda tangan dibiarkan kosong, tanpa teks pengganti.

PDF APL-01 tidak perlu diubah: tanda tangan pemohon di sana sudah dibatasi status `diterima`.

## B. Hanya peserta yang bisa menyetujui APL-02

File: `app/Livewire/Asesmen/AsesmenForm.php`.

`asesmenYangBolehDiakses()` (baris 125) mengizinkan `super-admin`, `admin`, dan `asesor` membuka asesmen siapa pun. `simpan()` (baris 48) memakai pemeriksaan yang sama, lalu selalu mengisi `tgl_asesi_setuju` dengan `now()` (baris 92), siapa pun yang menyimpan.

1. Di awal `simpan()`, setelah `asesmenYangBolehDiakses()`, tolak bila `$asesmen->user_id` bukan pengguna yang login: `abort_unless(..., 403, 'APL-02 hanya bisa diisi oleh peserta yang bersangkutan.')`. Pemeriksaan di server ini wajib; menyembunyikan tombol saja tidak cukup.
2. Staf tetap bisa **membuka** formulir. `tests/Feature/Security/PeranTest.php` baris 54 mengujinya dan harus tetap lulus.
3. Kirim ke view penanda bahwa pengguna hanya melihat, dihitung di `render()` dari pemilik asesmen. Jangan dijadikan properti publik yang bisa diubah dari browser.
4. Di `resources/views/livewire/asesmen/asesmen-form.blade.php`:
   - nonaktifkan pilihan K/BK dan isian bukti (baris 109, 115, 121) bila terkunci **atau** hanya melihat;
   - sembunyikan tombol "Simpan & Kirim APL-02" (baris 137) bagi staf;
   - tampilkan keterangan singkat: "Anda melihat APL-02 milik peserta. Hanya peserta yang bisa mengisi dan mengirimnya."

Data lama: tidak ada catatan siapa yang dulu menyimpan, jadi tanggal persetujuan yang sudah ada **tidak bisa** dipastikan berasal dari peserta. Jangan mengubahnya lewat migrasi atau query. Bila ada asesmen yang diragukan, pemilik yang memutuskan.

Bila pemilik menjawab staf **boleh** mengisi, jangan lanjutkan langkah di atas. Kembalikan ke pemilik untuk menentukan alurnya, karena `Apl02ReviewController::review` (baris 113) menolak review selama `tgl_asesi_setuju` kosong.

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
3. Jalankan `php artisan test` sebelum mengubah apa pun (saat ini 195 test lulus).
4. Tanpa force push, setiap perubahan perilaku disertai feature test, tanpa rahasia atau data peserta asli di diff, test, atau deskripsi PR.

## Test wajib

Pakai pola `htmlPdf()` di `tests/Feature/Apl/PdfBlokAdminTest.php` untuk memeriksa isi PDF, dan `Livewire::test` seperti di `tests/Feature/Apl/Apl02Test.php`.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | PDF APL-02, peserta punya tanda tangan, `tgl_asesi_setuju` kosong | Gambar tanda tangan asesi tidak ada, tanggal `-`, nama asesi tetap tampil |
| 2 | PDF APL-02 setelah peserta mengirim | Gambar tanda tangan dan tanggal asesi tampil |
| 3 | `admin`, `asesor`, dan `super-admin` memanggil `simpan` pada asesmen peserta | 403; `tgl_asesi_setuju`, status, dan detail KUK tidak berubah |
| 4 | Ketiga peran itu membuka formulir APL-02 peserta | 200; tanpa tombol "Simpan & Kirim APL-02"; pilihan dan isian nonaktif |
| 5 | Peserta menyimpan APL-02 miliknya | Tetap berhasil dan mengisi `tgl_asesi_setuju` |
| 6 | PDF APL-01, dokumen tanpa baris | Kotak "Tidak Ada" tercentang; HTML tidak memuat `✓` |
| 7 | PDF APL-01, baris ada tetapi `path` kosong | Status `pending`: hanya "Tidak Ada" tercentang. Status `memenuhi_syarat` atau `tidak_memenuhi_syarat`: kolom keputusan itu yang tercentang, bukan "Tidak Ada" |
| 8 | PDF APL-01, file ada dengan status `pending`, `memenuhi_syarat`, dan `tidak_memenuhi_syarat` | Kotak "Tidak Ada" tidak tercentang; kolom lain sesuai status |
| 9 | Tanggal bulan Desember, Maret, dan Januari di PDF APL-01 dan APL-02, dengan dan tanpa blok admin | "Desember", "Maret", "Januari"; tidak ada nama bulan Inggris |
| 10 | Tanggal kosong | `-`, bukan tanggal hari ini |

Test lama yang perlu disesuaikan: `tests/Feature/Apl/PdfBlokAdminTest.php` baris 120, 121, 140, 144, dan 211 mengharapkan nama bulan Inggris (`February`, `March`, `January`). Ganti nama bulannya saja, jangan melemahkan pemeriksaannya.

Kriteria selesai:

- [ ] 10 test di atas lulus, seluruh suite lulus, CI GitHub di PR hijau.
- [ ] Uji manual dengan data CONTOH: buka PDF APL-01 dan APL-02 hasil unduhan, pastikan kotak centang tercetak (bukan `?`) dan tanggal berbahasa Indonesia. Test HTML tidak bisa membuktikan bentuk huruf di PDF.

## Di luar lingkup

Jangan dikerjakan di paket ini, cukup dicatat: peserta bisa mengirim APL-02 walaupun sebagian KUK belum dijawab, karena KUK kosong dilewati tanpa peringatan (`AsesmenForm::simpan` baris 80–87).

## Serah terima dan deploy

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-14.md` (folder utama LSP, tidak ikut Git), termasuk jawaban pemilik soal bagian B. **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Deploy bersama atau sesudah Paket 13. Tidak ada migrasi dan tidak ada perubahan `.env`.
- Setelah deploy: unduh satu PDF APL-02 yang belum dikirim peserta; kotak tanda tangan asesi harus kosong.
