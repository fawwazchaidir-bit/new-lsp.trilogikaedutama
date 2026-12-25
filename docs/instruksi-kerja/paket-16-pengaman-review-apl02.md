# Instruksi Kerja Paket 16: Pengaman Pengisian dan Review APL-02

Tanggal: 25 Desember 2026. Dasar kode: `main` `0e1d7f76`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket 16 menutup tiga celah yang tersisa sesudah Paket 14. Ukurannya kecil: satu branch, tanpa migrasi, tanpa perubahan `.env`.

1. Staf masih bisa mengisi APL-02 dan mencatat persetujuan kertas walaupun pendaftaran peserta sudah tidak berstatus `diterima`.
2. Asesor masih bisa me-review APL-02 dari pendaftaran yang sudah tidak berstatus `diterima`.
3. Review asesor tidak dijaga dari halaman usang. Asesor bisa menilai jawaban yang belum pernah ia lihat, atau menimpa review asesor lain tanpa tahu.

## Keputusan pemilik (25 Desember 2026)

| No | Keputusan | Akibat di kode |
| --- | --- | --- |
| K1 | Pengisian staf, persetujuan kertas, dan review **ditolak** bila pendaftaran tidak lagi berstatus `diterima` | Bagian A dan B |
| K2 | Asesor **boleh** menilai peserta yang APL-02-nya ia isikan sendiri (draf maupun kertas) | Tidak ada pembatasan baru. Kunci dengan test di bagian D |

Melihat APL-02 dan mengunduh PDF **tetap boleh** walaupun pendaftaran tidak lagi diterima. Itu arsip, bukan pengisian.

## Kondisi kode sekarang

- `app/Livewire/Asesmen/AsesmenForm.php` baris 294–310, `asesmenYangBolehDiakses()`: syarat pendaftaran `diterima` hanya berlaku untuk peserta (baris 305–309). Staf langsung lolos di baris 299–301. Akibatnya `simpanDraf()` (baris 87) dan `simpanKertas()` (baris 110) tetap jalan untuk pendaftaran yang berstatus `tidak diterima` atau kembali ke `daftar`.
- `app/Http/Controllers/Apl02ReviewController.php` baris 72–82, `isi()`: sudah memeriksa `diterima`. Ini satu-satunya jalur staf yang sudah benar.
- `Apl02ReviewController::review()` baris 128–155:
  - tidak memeriksa status pendaftaran;
  - tidak mengunci baris, jadi dua asesor yang menyimpan bersamaan saling menimpa;
  - tidak memeriksa apakah jawaban atau persetujuan berubah sejak halaman `show` dibuka. Contoh: asesor membuka halaman, lalu peserta mengirim ulang jawaban yang berbeda. Asesor kemudian menyimpan "kompeten" untuk jawaban yang belum ia lihat.
- Penjagaan halaman usang yang sudah ada untuk pengisian: `AsesmenForm::sidikDari()` baris 211–228 dan `simpanTerkunci()` baris 236–271. Paket ini memakai cara yang sama.

## A. Tolak pengisian staf bila pendaftaran tidak lagi diterima

1. Tambahkan di `app/Models/Asesmen.php` method `pendaftaranMasihDiterima(): bool`, yang memeriksa `DataSertifikasi` dengan `user_id` dan `schema_id` yang sama berstatus `diterima`. Pindahkan pemeriksaan di `AsesmenForm` baris 305–307 agar memakai method ini, supaya aturannya ada di satu tempat.
2. Di `AsesmenForm::simpanTerkunci()`, di dalam transaksi dan sesudah `lockForUpdate()`, tolak bila `! $asesmen->pendaftaranMasihDiterima()`. Pesannya: "Pendaftaran peserta ini tidak lagi berstatus diterima. APL-02 tidak dapat diisi atau diubah." Pemeriksaan ini berlaku untuk `simpan`, `simpanDraf`, dan `simpanKertas`. Untuk peserta, pemeriksaan ini menjadi lapis kedua: status bisa berubah ketika halaman sedang terbuka.
3. Staf tetap boleh **membuka** halaman APL-02 (`mount` dan `render`). Bila pendaftaran tidak lagi diterima, tampilkan peringatan di atas formulir, dan matikan tombol "Simpan draf" dan "Simpan persetujuan kertas". Penolakan di server tetap wajib; tombol mati hanya untuk kenyamanan.

## B. Tolak review bila pendaftaran tidak lagi diterima, dan kunci barisnya

Ubah `Apl02ReviewController::review()`:

1. Jalankan pemeriksaan dan `update` di dalam `DB::transaction` dengan `Asesmen::whereKey($asesmen->id)->lockForUpdate()->firstOrFail()`.
2. Urutan pemeriksaan di dalam transaksi:
   1. `pendaftaranMasihDiterima()`. Bila salah, tolak dengan pesan "Pendaftaran peserta ini tidak lagi berstatus diterima. Review tidak dapat disimpan."
   2. `sudahDisetujuiAsesi()`, yang sudah ada di baris 135. Pindahkan ke dalam transaksi.
   3. Sidik halaman (bagian C).
3. Penolakan mengarahkan kembali ke `admin.apl02.show` dengan `error`, dan tidak mengubah apa pun. Isian `hasil_asesmen` dan `catatan_asesor` dikembalikan dengan `withInput()`, supaya catatan asesor yang panjang tidak hilang.
4. Di `resources/views/asesmen/admin/show.blade.php`, bila pendaftaran tidak lagi diterima, tampilkan peringatan dan matikan formulir review (baris 244–296) serta tombol "Isi APL-02" (baris 49–51). Caranya sama dengan saat asesi belum menyetujui.

## C. Penjagaan halaman usang untuk review

1. Pindahkan isi `AsesmenForm::sidikDari()` ke model `Asesmen`, sebagai `sidikIsian(): string` dengan isi dan urutan yang sama persis: jawaban (KUK, K/BK, bukti) ditambah empat kolom persetujuan. `AsesmenForm` memanggil method model ini. Test Paket 14 tentang halaman usang harus tetap lulus tanpa diubah.
2. Tambahkan `Asesmen::sidikReview(): string` = hash dari `sidikIsian()` ditambah nilai mentah `hasil_asesmen`, `catatan_asesor`, `asesor_id`, dan `tgl_asesor_setuju`.
3. `show()` mengirim `sidikReview()` ke view. Formulir review mengirimkannya sebagai `<input type="hidden" name="sidik">`. Validasi di `review()`: `'sidik' => ['required', 'string', 'size:64']`.
4. Di dalam transaksi (bagian B), bandingkan dengan `hash_equals` terhadap `sidikReview()` baris yang terkunci, yang `detailKuks`-nya dimuat ulang. Bila berbeda, tolak dengan pesan: "Isian, persetujuan, atau review APL-02 ini sudah berubah sejak halaman dibuka. Muat ulang halaman, periksa kembali, lalu simpan review lagi."
5. Mengubah review yang sudah ada **tetap boleh**, seperti sekarang, asalkan dari halaman yang terbaru. Paket ini tidak mengubah siapa yang boleh mengubah review.

## D. Asesor yang mengisi juga boleh menilai (K2)

Tidak ada kode baru. Pastikan tidak ada pemeriksaan yang membandingkan `asesor_id` atau `kertas_dicatat_oleh` dengan pengguna yang me-review. Tambahkan test regresi supaya aturan ini tidak berubah tanpa sengaja (test 9 dan 10 di bawah).

## Di luar paket ini

- **FR.IA.01 dan FR.IA.03** (`Admin/FrIa01Controller::store`, `Admin/FrIa03Controller::store`) juga tidak memeriksa status pendaftaran. Keputusan K1 menyebut pengisian dan review APL-02, jadi FR.IA **tidak** diubah di paket ini. Bila pemilik ingin aturan yang sama untuk FR.IA, pemilik akan memutuskannya terpisah.
- Siapa yang boleh mengubah review yang sudah ada tidak diubah.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-16-pengaman-review`.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum mengubah apa pun dan catat jumlahnya.
4. Tanpa force push. Tidak ada test lama yang boleh dihapus atau dilemahkan. Test lama harus lulus tanpa diubah. Satu-satunya penyesuaian yang boleh: menambahkan kiriman `sidik` pada test yang memanggil review (`PATCH /admin/apl-02/{asesmen}`), yaitu di `tests/Feature/Apl/PersetujuanAsesiTest.php` dan `tests/Feature/Security/PeranTest.php`. Sebutkan setiap penyesuaian di draf PR.
5. Data uji memakai data CONTOH buatan factory, bukan data peserta asli.

## Test wajib

Tambahkan di `tests/Feature/Apl/PengamanReviewTest.php`. Untuk K1, jalankan dengan dataset dua status selain `diterima` di `DataSertifikasi::STATUSES`, yaitu `daftar` dan `tidak diterima`.

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Staf `simpanDraf` untuk pendaftaran yang tidak lagi diterima | Ditolak dengan pesan K1; jawaban tidak berubah |
| 2 | Staf `simpanKertas` untuk pendaftaran yang tidak lagi diterima | Ditolak; kolom `kertas_*` tidak berubah |
| 3 | Halaman staf dibuka saat pendaftaran diterima, lalu status diubah admin, lalu staf menyimpan | Ditolak |
| 4 | Peserta mengirim dari halaman yang dibuka sebelum statusnya berubah | Ditolak |
| 5 | Staf membuka APL-02 dan PDF pendaftaran yang tidak lagi diterima | 200; peringatan tampil; tombol simpan mati |
| 6 | Review untuk pendaftaran yang tidak lagi diterima | Ditolak; `hasil_asesmen`, `asesor_id`, dan `tgl_asesor_setuju` tetap; catatan yang diketik kembali ke formulir |
| 7 | Asesor membuka `show`, peserta mengirim ulang dengan jawaban berbeda, lalu asesor menyimpan dengan sidik lama | Ditolak dengan pesan halaman usang; tidak ada yang tersimpan |
| 8 | Asesor A dan B membuka `show`; A menyimpan; B menyimpan dengan sidik lama | B ditolak; review A tetap |
| 9 | Asesor yang menyimpan draf, lalu peserta mengirim, lalu asesor yang sama me-review | Berhasil |
| 10 | Asesor yang mencatat persetujuan kertas lalu me-review | Berhasil |
| 11 | Review tanpa `sidik` atau dengan `sidik` sembarang | 302 dengan error validasi atau halaman usang; tidak ada yang tersimpan |
| 12 | Review dari halaman terbaru, lalu mengubah review sekali lagi dari halaman yang dimuat ulang | Keduanya berhasil |

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `php artisan test` | Lulus semua; jumlah bertambah minimal 12 |
| 2 | `git grep -n "sidikDari"` | Tidak ada lagi di `AsesmenForm`; logika hanya di model |
| 3 | `php artisan route:cache` dan `view:cache` | Berjalan tanpa error |
| 4 | Uji manual dengan data CONTOH | Ubah status pendaftaran menjadi ditolak, lalu coba simpan draf, kertas, dan review; ketiganya ditolak dengan pesan yang jelas |
| 5 | Uji manual dua tab | Tab lama tidak bisa menyimpan review sesudah tab baru menyimpan |

## Serah terima

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-16.md` (folder utama LSP, tidak ikut Git). Isinya: jumlah test sebelum dan sesudah, test lama yang disesuaikan (bila ada), dan hasil uji manual. **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Tidak ada migrasi dan tidak ada perubahan `.env`. Deploy bersama rilis berikutnya.
