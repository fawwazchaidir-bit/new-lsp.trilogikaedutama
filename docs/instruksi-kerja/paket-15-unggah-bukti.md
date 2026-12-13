# Instruksi Kerja Paket 15: Unggah Bukti Persyaratan Tersimpan Otomatis

Tanggal: 13 Desember 2026. Dasar kode: `main` `354c8698`.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Permintaan pemilik: berkas yang diunggah peserta harus **langsung tersimpan**, lalu peserta cukup menekan satu tombol **kirim** di akhir. Batas ukuran tiap berkas naik dari 1 MB menjadi **2 MB** (keputusan pemilik 13 Desember 2026). Ukuran: sedang, satu branch, tanpa migrasi.

## Masalah sekarang

Formulir mengirim kelima berkas dalam satu permintaan, dan `GuestController::simpanBuktiPersyaratan` (baris 183) memvalidasi semuanya sekaligus. Sudah dicoba dengan mengunggah berkas sungguhan ke aplikasi lokal:

| Percobaan | Hasil |
| --- | --- |
| Lima berkas benar, masing-masing 600 KB | Kelimanya tersimpan |
| Empat berkas benar dan satu 1,5 MB | **Tidak satu pun tersimpan** |
| Tiga berkas dari lima | Tiga tersimpan, peserta dipindahkan ke dashboard |

Jadi satu berkas yang ditolak menggagalkan semua berkas lain. Browser juga mengosongkan semua pilihan, sehingga peserta harus memilih ulang kelimanya. Pesannya berbahasa Inggris dan tidak menyebut dokumennya: "The file.2 field must not be greater than 1024 kilobytes." Akhirnya peserta mengunggah satu per satu supaya aman. Kode di server production sama dengan `main` untuk bagian ini.

## Perilaku yang diinginkan

1. Peserta memilih berkas. Berkas langsung diunggah dan disimpan, tanpa menekan tombol.
2. Tiap dokumen punya statusnya sendiri: belum diunggah, sedang mengunggah, tersimpan, atau gagal beserta alasannya.
3. Dokumen yang gagal tidak memengaruhi dokumen lain.
4. Bila halaman ditutup dan dibuka lagi, semua yang berstatus tersimpan masih ada.
5. Tombol **Kirim Bukti Persyaratan** di akhir memeriksa kelengkapan. Bila ada yang kurang, sebutkan nama dokumennya.

**ASUMSI, belum dikonfirmasi pemilik:** pengiriman akhir mewajibkan kelima dokumen, sama seperti penanda "Selesai" di halaman APL-01 (`GuestController::index` baris 35–42). Dokumen yang sudah tersimpan tetap tersimpan walaupun pengiriman ditolak karena belum lengkap.

## A. Simpan satu berkas

### A1. Method bersama

Di `app/Http/Controllers/GuestController.php`, ganti isi perulangan `simpanBuktiPersyaratan` (baris 194–216) dengan satu method yang menyimpan **satu** jenis dokumen. Method ini dipakai unggahan otomatis (A2) dan pengiriman akhir (C). Urutannya:

1. Simpan berkas baru ke disk `private` dengan nama acak, seperti sekarang.
2. Pastikan hasilnya jalur yang sah dan berkasnya ada. Disk `private` memakai `'throw' => false`, jadi penulisan yang gagal bisa mengembalikan `false` tanpa exception. Sekarang nilai itu ikut tersimpan sebagai `path`, dan berkas lama tetap dihapus.
3. Perbarui database dalam transaksi. Kunci baris `users` milik peserta dengan `lockForUpdate()`, seperti di `daftarSertifikasi` (baris 247). Tabel `bukti_persyaratans` tidak punya indeks unik, sehingga dua unggahan bersamaan untuk jenis yang sama bisa membuat baris ganda.
4. Hapus berkas lama **setelah** transaksi berhasil.
5. Bila langkah 2 atau 3 gagal: hapus berkas baru, biarkan data dan berkas lama, catat ke log tanpa nama atau isi berkas, lalu laporkan gagal.

Status kembali ke `pending` bila berkas diganti, seperti sekarang. Baris dengan `path` kosong untuk jenis yang tidak diunggah tidak perlu dibuat lagi. Baris lama seperti itu tetap ada dan harus tetap dianggap "belum diunggah".

### A2. Rute unggahan otomatis

`POST /bukti-persyaratan/{jenis}`, di grup `auth` yang sama dengan rute bukti persyaratan (`routes/web.php` baris 94–97):

- `{jenis}` hanya menerima kunci `BuktiPersyaratan::JENIS`; selain itu 404. Nilainya tidak boleh menjadi nama folder sebelum diperiksa.
- Satu berkas wajib ada. Pakai `BuktiPersyaratan::ATURAN_FILE` dengan `required` menggantikan `nullable`, jangan menulis ulang batas ukuran atau formatnya.
- Data selalu milik `auth()->id()`. Jangan menerima ID pengguna dari permintaan.
- Beri `throttle:30,1`.
- Balasan sukses (200, JSON): jenis, status, dan alamat `bukti.persyaratan.lihat`. Jangan kirim `path`.
- Balasan gagal: 422 untuk berkas yang ditolak, 500 bila penyimpanan gagal, dengan pesan sesuai bagian D.

Hanya balasan sukses dari server yang boleh membuat tampilan menulis "Tersimpan".

## B. Halaman unggah

1. Gabungkan `resources/views/guest/bukti_persyaratan.blade.php` dan `bukti_persyaratan_edit.blade.php` menjadi satu view. Isinya hampir sama, dan perbedaannya hanya ada tidaknya data. `GuestController::buktiPersyaratan` (baris 145) selalu merender view itu.
2. Skrip provinsi, kabupaten, dan kecamatan serta pustaka Choices di kedua view tidak dipakai di halaman ini. Jangan dibawa. Judul "Data Diri" diganti "Bukti Persyaratan".
3. Setiap dokumen: label, keterangan `KETERANGAN_FILE`, status, tautan "Lihat Dokumen" bila ada, penilaian admin (Pending, Diterima, Ditolak) seperti sekarang, dan pilihan berkas. Hubungkan `<label for>` dengan `id` input; sekarang keduanya kosong.
4. Skrip dengan `fetch` atau `XMLHttpRequest` (supaya ada persentase), memakai token di `<meta name="csrf-token">`. Tidak perlu pustaka baru.
5. Saat berkas dipilih:
   - periksa ukuran dan format di browser lebih dulu, supaya pesan muncul seketika. Pemeriksaan server tetap yang menentukan;
   - bila dokumen lama sudah **Diterima** admin, minta konfirmasi: "Dokumen ini sudah diterima admin. Mengganti berkas membuatnya harus diperiksa ulang. Lanjutkan?" Tanpa konfirmasi ini, salah pilih berkas langsung menghapus dokumen yang sudah disetujui;
   - nonaktifkan input dokumen itu selama mengunggah, dan kosongkan setelah berhasil supaya tidak terkirim dua kali;
   - bila gagal, dokumen lama dan statusnya tetap tampil, dengan tombol **Coba lagi**.
6. Beberapa dokumen boleh diunggah bersamaan.
7. Status diumumkan ke pembaca layar (`aria-live="polite"`) dan tidak hanya dibedakan warna.
8. Selama ada unggahan berjalan: tombol kirim nonaktif, dan browser memperingatkan bila halaman ditutup.

## C. Pengiriman akhir

Tombol **Kirim Bukti Persyaratan** memakai rute yang sudah ada, `bukti.persyaratan.store` dan `bukti.persyaratan.update`.

- Server menghitung kelengkapan dari database, bukan dari kiriman browser. "Ada" berarti `path` terisi. Buat satu method di model `BuktiPersyaratan` yang mengembalikan jenis yang masih kurang, dan pakai juga di `GuestController::index`.
- Kurang: kembali ke halaman unggah dengan pesan, misalnya "Belum lengkap: Copy KTP, CV (Curriculum Vitae)". Tidak ada data yang berubah.
- Lengkap: kembali ke halaman APL-01 dengan pesan "Bukti persyaratan lengkap dan terkirim. Tunggu pemeriksaan admin."
- **Tanpa JavaScript**, formulir yang sama tetap mengirim berkas. Proses tiap berkas sendiri-sendiri lewat method A1: yang sah disimpan, yang ditolak dilaporkan dengan nama dokumennya. Satu berkas yang salah tidak boleh lagi membatalkan yang lain.

Tidak ada kolom "sudah dikirim" di database, jadi pengiriman akhir hanya memastikan kelengkapan. Admin tetap melihat dokumen begitu tersimpan, seperti sekarang.

## D. Pesan

Semua berbahasa Indonesia dan menyebut label dokumen. Jangan menampilkan "file.2" atau pesan exception.

| Keadaan | Pesan |
| --- | --- |
| Lebih dari 2 MB | "Copy KTP belum tersimpan: ukuran berkas 2,7 MB, maksimal 2 MB." |
| Format salah, termasuk HEIC dari iPhone | "Copy KTP belum tersimpan: gunakan PDF, JPG, atau PNG." |
| Batas server terlampaui (413 atau `UPLOAD_ERR_INI_SIZE`) | Sama dengan pesan ukuran |
| Sesi berakhir (401 atau 419) | "Sesi Anda berakhir. Muat ulang halaman, lalu masuk lagi. Dokumen yang sudah tersimpan tidak hilang." |
| Terlalu sering (429) | "Terlalu banyak unggahan. Tunggu satu menit, lalu coba lagi." |
| Jaringan putus atau 500 | "Copy KTP belum tersimpan karena gangguan. Coba lagi." |

## E. Batas ukuran 2 MB

Batas ditulis di **satu tempat**: konstanta di `app/Models/BuktiPersyaratan.php`. `ATURAN_FILE` (baris 21, menjadi `max:2048`), `KETERANGAN_FILE` (baris 23), pemeriksaan di browser, dan pesan bagian D semuanya mengambil dari sana.

Teks yang masih menulis "1MB" langsung dan harus ikut mengambil dari konstanta:

| File | Baris |
| --- | --- |
| `resources/views/dataSertifikasi/create-manual.blade.php` (input manual admin) | 348, 358, 368, 378, 388 |
| `resources/views/guest/apl_01/index.blade.php` | 452 |

`guest/berkas.blade.php` dan `guest/berkas_edit.blade.php` juga menulis "1 MB", tetapi keduanya tidak dipakai lagi dan dibersihkan di Paket 10. Batas gambar di modul lain (mis. FB Ads) tidak berubah.

### Batas kiriman di server

Pengaturan bawaan PHP adalah `upload_max_filesize` 2 MB dan `post_max_size` 8 MB. Sudah dicoba: lima berkas 1,9 MB dalam **satu** kiriman ditolak dengan error 413 oleh middleware `ValidatePostSize`, sebelum controller dijalankan.

- Unggahan otomatis (bagian A) tidak terkena, karena mengirim satu berkas per permintaan.
- **Input manual admin** (`apl.manual.store`) dan formulir tanpa JavaScript masih mengirim lima berkas sekaligus, jadi terkena. Di input manual, seluruh isian admin ikut hilang.

Yang dikerjakan:

1. Nilai yang dibutuhkan di server: `upload_max_filesize` minimal 3 MB dan `post_max_size` minimal 12 MB. Batas berkas server sengaja lebih besar dari 2 MB, supaya penolakan ditangani aplikasi dengan pesan yang jelas. Tulis di `docs/DEPLOY.md`.
2. Di halaman input manual admin, jumlahkan ukuran berkas yang dipilih sebelum dikirim. Bila satu berkas melebihi 2 MB, tampilkan pesan dan jangan kirim, supaya isian lain tidak hilang.
3. Tangani 413 untuk kedua formulir dengan halaman atau pesan berbahasa Indonesia, bukan halaman error bawaan.

## Persiapan dan aturan kerja

1. Ambil `main` terbaru, buat branch `perbaikan/paket-15-unggah-bukti`. Paket 14 dikerjakan di branch lain dan tidak bergantung pada paket ini; bila sudah masuk `main`, mulai dari sana.
2. Siapkan `.env` uji dari `.env.example` dengan `APP_ENV=testing`; jangan memakai `.env` server.
3. Jalankan `php artisan test` sebelum mengubah apa pun dan catat jumlahnya (195 di `354c8698`).
4. Tanpa force push, setiap perubahan perilaku disertai feature test, tanpa rahasia atau dokumen peserta asli di diff, test, atau deskripsi PR. Pakai berkas CONTOH.

## Test wajib

| No | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | Unggah satu dokumen sah ke rute baru | 200, satu baris `pending`, berkas ada di disk `private` dengan nama acak; balasan tanpa `path` |
| 2 | Berkas 2049 KB, dan berkas bukan PDF/JPG/PNG yang dinamai `.pdf` | 422, pesan menyebut label dokumen; dokumen lama tetap ada |
| 3 | `{jenis}` di luar daftar, termasuk percobaan `..` | 404, tidak ada berkas atau baris |
| 4 | Belum login | Ditolak, tidak ada berkas |
| 5 | Mengirim `user_id` peserta lain | Tersimpan atas nama yang login; data peserta lain tidak berubah |
| 6 | Mengganti dokumen yang sudah `memenuhi_syarat` | Berkas baru ada, yang lama terhapus, status `pending`, tetap satu baris |
| 7 | Penyimpanan gagal (disk mengembalikan `false` atau melempar exception) | 500; baris, status, dan berkas lama tidak berubah |
| 8 | Database gagal setelah berkas tersimpan | Berkas baru dihapus, berkas lama tetap ada |
| 9 | Kirim akhir dengan dokumen kurang, termasuk baris lama yang `path`-nya kosong | Pesan menyebut yang kurang; tidak ada data berubah |
| 10 | Kirim akhir dengan lima dokumen | Pesan berhasil; halaman APL-01 menampilkan (5/5) |
| 11 | Formulir tanpa JavaScript: empat berkas benar dan satu terlalu besar | Empat tersimpan, satu dilaporkan dengan nama dokumennya |
| 12 | Halaman untuk peserta baru dan peserta yang sudah punya dokumen | Keduanya 200 dengan view yang sama, status tiap dokumen benar |
| 13 | Berkas tepat 2048 KB dan berkas 1,5 MB | Tersimpan, lewat unggahan otomatis maupun input manual admin |
| 14 | Halaman bukti persyaratan, ringkasan APL-01, dan input manual admin | Menampilkan "2 MB"; tidak ada lagi "1 MB" atau "1MB" |
| 15 | Kiriman melebihi batas server (`PostTooLargeException`) | 413 dengan pesan berbahasa Indonesia |

Test lama yang disesuaikan: `tests/Feature/Apl/Apl01Test.php` baris 150–168. Baris 163 mengharapkan dua baris karena jenis tanpa berkas dibuatkan baris kosong; sekarang menjadi satu. Pemeriksaan nama acak dan penghapusan berkas lama tetap dipertahankan.

Kriteria selesai:

- [ ] 15 test di atas lulus, seluruh suite lulus, CI GitHub di PR hijau.
- [ ] Uji di browser dengan berkas CONTOH, di layar ponsel dan komputer: pilih lima berkas berturut-turut tanpa menunggu, satu di antaranya terlalu besar. Empat harus tersimpan, satu gagal dengan alasan. Muat ulang halaman; status harus sama.
- [ ] Uji jaringan diputus saat mengunggah: tampil gagal, bukan "Tersimpan", dan "Coba lagi" berhasil.
- [ ] Uji dengan JavaScript dimatikan.

## Di luar lingkup

Cukup dicatat, jangan dikerjakan:

- Foto dari kamera ponsel sering masih lebih besar dari 2 MB. Mengecilkan gambar otomatis di browser tidak diminta di paket ini.
- Peserta masih bisa mengganti dokumen setelah pendaftarannya diterima.

## Serah terima dan deploy

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-15.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
- Tidak ada migrasi dan tidak ada perubahan `.env`. **Sebelum** deploy, admin server menaikkan `upload_max_filesize` dan `post_max_size` sesuai bagian E (di cPanel: MultiPHP INI Editor) untuk `lsp.trilogikaedutama.id` saja, lalu memeriksa nilainya lewat web, bukan lewat terminal, karena keduanya bisa berbeda. Periksa lagi setelah tukar folder: pengaturan yang tersimpan di dalam folder aplikasi bisa tertinggal di folder lama. Jangan meninggalkan halaman `phpinfo` di server.
- Setelah deploy: dengan akun uji, unggah satu berkas sekitar 1,9 MB, muat ulang halaman, dan pastikan masih tersimpan. Coba juga input manual admin dengan lima berkas CONTOH sekitar 1,9 MB.
