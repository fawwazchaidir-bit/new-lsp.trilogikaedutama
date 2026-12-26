# Instruksi Kerja Paket 18: Dokumen Web Utama Masih Menyebut Kunci Lama untuk Kiriman LSP

Tanggal: 26 Desember 2026. Repo yang diubah: **web utama** (`web-trilogika-utama`), dasar `main` `275290f4` (Paket 11 sudah di-merge lewat PR #73). Instruksi ini disimpan di repo LSP seperti instruksi lainnya.

> Rahasia internal. Bagikan hanya ke developer yang mengerjakannya.

Paket kecil, **hanya dokumen**, satu branch di repo web utama. Tanpa perubahan kode, migrasi, maupun `.env`. Kerjakan sesudah Paket 17, kecuali pemilik meminta urutan lain.

## Masalah

Sejak Fase 2, web utama memakai **satu kunci per klien** (`app/Http/Middleware/ValidateApiKey.php`, konstanta `KLIEN`):

| Kunci di `.env` web utama | Membuka | Dipakai oleh |
| --- | --- | --- |
| `APL_API_KEY` | `/api/peserta/*` | Aplikasi LSP (harus sama dengan `APL_API_KEY` di `.env` LSP) |
| `PESERTA_API_KEY` | `POST /api/lms/certificates`, `GET /api/lms/certificates/by-email` | LMS |

`README.md`, `.env.example`, `routes/api.php`, dan `docs/KONTRAK-APL-WEB-UTAMA.md` sudah benar. Empat dokumen operasional masih menulis bahwa `PESERTA_API_KEY` dipakai "aplikasi APL" atau membuka endpoint APL. Orang yang deploy dengan mengikuti dokumen itu bisa memasang kunci LSP di variabel yang salah. Akibatnya kiriman LSP ditolak 401, atau satu kunci dipakai bersama LSP dan LMS.

Peringatan log yang sebenarnya menyebut nama variabelnya: `API key server-to-server belum dikonfigurasi (APL_API_KEY kosong)` atau `(... PESERTA_API_KEY kosong)`. Peringatan itu hanya muncul saat ada permintaan ke endpoint terkait.

## Yang diubah

Nomor baris mengacu ke `main` `275290f4`.

### A. `docs/CHECKLIST-TIM.md`

1. Baris 9: "`PESERTA_API_KEY` dan `LMS_WEBHOOK_SECRET` yang kosong ... endpoint APL/LMS-nya saja yang menjawab 401". Sebutkan ketiganya dengan benar: `APL_API_KEY` kosong membuat `/api/peserta/*` (kiriman LSP) menjawab 401; `PESERTA_API_KEY` kosong membuat endpoint LMS berkunci menjawab 401; `LMS_WEBHOOK_SECRET` kosong membuat webhook LMS ditolak.
2. Blok `.env` baris 45: komentar `# sama di aplikasi APL & LMS` menjadi `# sama dengan di LMS (header X-API-Key); bukan untuk LSP`. Tambahkan satu baris `APL_API_KEY=` dengan komentar: kosongkan sampai integrasi LSP dinyalakan, lalu isi kunci baru yang sama dengan `.env` LSP, mengikuti `docs/DEPLOY.md` repo LSP. Jangan menulis contoh nilai.
3. Baris 71: "nilai barunya dipasang di aplikasi APL dan LMS" menjadi: `PESERTA_API_KEY` dan `LMS_API_KEY` baru dipasang di LMS. `APL_API_KEY` adalah kunci tersendiri; ikuti bagian Rotasi kunci di `docs/KONTRAK-APL-WEB-UTAMA.md`.
4. Baris 100: arti warning *belum dikonfigurasi* ditulis ulang: nama variabel yang kosong tertulis di pesannya (`APL_API_KEY`, `PESERTA_API_KEY`, atau `LMS_WEBHOOK_SECRET`). Warning `APL_API_KEY kosong` wajar selama integrasi LSP belum dinyalakan.

### B. `docs/TUGAS-DEVELOPER.md`

1. Baris 192: komentar `# ... Update juga di aplikasi APL & LMS` menjadi `# ... Update juga di LMS (header X-API-Key)`. Tambahkan baris `APL_API_KEY=` dengan komentar yang sama seperti A.2.
2. Baris 197: "request ke endpoint APL/LMS ditolak 401" disesuaikan seperti A.1.
3. **Jangan** mengubah baris 184, 237, 244, dan 277. Baris-baris itu catatan riwayat tugas Fase 1 (rotasi kunci lama, kode yang dulu diganti) dan benar untuk masanya. Cukup tambahkan satu kalimat di bawah blok `.env` baris 190–196: "Sejak Fase 2, kiriman LSP memakai `APL_API_KEY` (lihat `docs/KONTRAK-APL-WEB-UTAMA.md`); `PESERTA_API_KEY` hanya untuk LMS."

### C. `docs/CHECKLIST-DEPLOY-FINAL.md`

1. Baris 118: tambahkan `APL_API_KEY` dengan keterangan "kosong = kiriman LSP 401; isi hanya saat menyalakan integrasi LSP (`docs/DEPLOY.md` repo LSP)". `PESERTA_API_KEY` diberi keterangan "LMS".
2. Baris 185 dan 304: arti warning disesuaikan seperti A.4.

### D. `docs/CHECKLIST-DEPLOY-PR-3-25.md`

Dokumen ini sudah digantikan `CHECKLIST-DEPLOY-FINAL.md`. Jangan menulis ulang isinya. Tambahkan satu baris peringatan di bawah judul: "Digantikan `docs/CHECKLIST-DEPLOY-FINAL.md`. Sebutan `PESERTA_API_KEY` untuk APL di dokumen ini sudah tidak berlaku; kiriman LSP memakai `APL_API_KEY`."

## Yang tidak diubah

- `docs/AUDIT-KEAMANAN-2026-12-02.md` dan `docs/TUGAS-DEVELOPER-S1-S5.md`: laporan dan rencana bertanggal, dibiarkan sebagai riwayat.
- `README.md`, `.env.example`, `routes/api.php`, `docs/KONTRAK-APL-WEB-UTAMA.md`: sudah benar.
- Kode (`ValidateApiKey`, `config/services.php`) dan `config/cors.php`.
- Kontrak di repo LSP tidak perlu ikut berubah, karena tidak ada isi kontrak yang berubah.

## Persiapan dan aturan kerja

1. Ambil `main` web utama terbaru, buat branch `perbaikan/paket-18-dokumen-kunci-api`.
2. Bila `main` sudah bergerak dari `275290f4`, cocokkan ulang nomor baris dengan `grep -n "PESERTA_API_KEY" docs/*.md`.
3. Tanpa force push. Jangan menulis nilai kunci, nama user cPanel, atau alamat server.
4. CI web utama harus tetap lulus. Tidak ada test baru karena hanya dokumen.

## Pemeriksaan wajib

| No | Pemeriksaan | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | `grep -rn "aplikasi APL" docs/` | Nol hasil di dokumen A–C |
| 2 | `grep -n "PESERTA_API_KEY" docs/CHECKLIST-TIM.md docs/CHECKLIST-DEPLOY-FINAL.md docs/TUGAS-DEVELOPER.md` | Setiap hasil di luar baris riwayat B.3 menyebut LMS, bukan APL atau LSP |
| 3 | `git diff --stat main` | Hanya empat berkas di `docs/` |
| 4 | `grep -nE "APL_API_KEY=[^ ]\|PESERTA_API_KEY=[^ <.]"` pada baris yang ditambahkan | Nol hasil (tidak ada nilai kunci) |

## Serah terima

- Push branch setelah pemilik setuju, tulis draf PR di `.pr-drafts/paket-18-web-utama.md` (folder utama LSP, tidak ikut Git). **Jangan membuka PR dan jangan merge**: dilakukan dari sesi audit.
