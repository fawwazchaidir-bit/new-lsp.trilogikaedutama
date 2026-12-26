# Prosedur deploy LSP (cPanel)

Jangan pernah menjalankan `php artisan test` di server.

Pakai PHP 8 dengan path lengkap bila `php` bawaan server bukan versi 8 (contoh cPanel:
`/opt/cpanel/ea-php82/root/usr/bin/php`). Cek dulu dengan `php -v`.

Kondisi server production dan cara rilis yang sudah terbukti jalan ada di bagian
[Server production](#server-production) dan [Rilis dengan tukar folder](#rilis-dengan-tukar-folder)
di akhir dokumen. Catatan tiap deploy ada di [`docs/deploy-log/`](deploy-log/).

## Setiap deploy

1. **Backup database** dan folder `storage/app`.
2. Ambil kode terbaru.
3. `composer install --no-dev --optimize-autoloader --no-scripts`, lalu `php artisan package:discover`
   (di server production `proc_open` dimatikan, sehingga skrip Composer gagal).
4. **Salin proteksi folder unggahan** (folder `storage/` tidak ikut Git):

   ```bash
   cp deploy/storage-htaccess storage/app/public/.htaccess
   ```

5. `php artisan migrate --force`
6. `php artisan config:cache`
7. `php artisan route:cache`

## Sekali saja: pindahkan tanda tangan lama

Tanda tangan sekarang disimpan di `storage/app/private`. Pindahkan file lama dari folder publik:

```bash
php artisan signatures:move-to-private
```

Bila perintah menyebut file **bukan gambar**, itu tanda insiden: file dipindahkan ke
`storage/app/private/karantina-signatures`. Jangan dihapus; laporkan ke pemilik proyek.

## Integrasi ke web utama

Peserta yang diterima dikirim ke web utama supaya sertifikatnya diterbitkan di sana. Kirimannya dijaga
sakelar `WEB_UTAMA_INTEGRASI` yang mati secara bawaan. Cara kerjanya (field, aturan penerimaan, kode
jawaban, pesan di kolom "Web Utama", batasan, dan rotasi kunci) ada di
[KONTRAK-APL-WEB-UTAMA.md](KONTRAK-APL-WEB-UTAMA.md); bagian ini hanya langkah menyalakannya.

> **Syarat:** web utama di server sudah memuat aturan "hanya mengisi yang kosong"
> (`PesertaController::storeFromApl`, ada di `main` web utama). Versi sebelumnya menimpa data peserta
> yang sudah ada, termasuk nama pada sertifikat yang sudah terbit.

`PESERTA_API_KEY` dan `REDESIGN_API_URL` (nama lama) tetap **kosong**. Kode ini tidak membacanya,
tetapi kode Fase 1 dan Fase 2 masih membacanya, termasuk bila rollback. Kosongkan di `.env` folder
yang sedang live **sebelum** disalin saat tukar folder.

Urutan menyalakan:

1. Deploy web utama yang memenuhi syarat di atas. Isi `APL_API_KEY` dengan **kunci baru**
   (bukan kunci lama dan bukan kunci LMS), jalankan `php artisan migrate --force`, pastikan
   `php artisan migrate:status | grep add_kode_skema` berstatus Ran, lalu `config:cache`.
   Variabel `APL_API_KEY` web utama dijelaskan di README web utama (tabel konfigurasi) dan di dokumen
   kontrak; nilainya tidak ada di repo. Deploy web utama mengikuti README-nya. Folder web utama memuat folder LSP dan LMS, jadi jangan ditukar atau
   dihapus seperti rilis LSP.
2. Deploy LSP dari `main` yang memuat sakelar ini, mengikuti "Rilis dengan tukar folder" (termasuk
   uji migrasi di database salinan). Bila server masih Fase 1, sesudah migrasi jalankan
   `php artisan users:make-super-admin <email>`.
3. Di `.env` LSP isi `WEB_UTAMA_API_URL=https://trilogikaedutama.id` dan `APL_API_KEY=` (kunci yang
   sama), tanpa tanda kutip. **Biarkan `WEB_UTAMA_INTEGRASI=false`.**
4. Uji sambungan dari folder LSP. Perintah ini hanya membaca, dengan email rekaan:

   ```bash
   curl -s -w '\n%{http_code}\n' -H 'Accept: application/json' \
     -H "X-API-Key: $(grep '^APL_API_KEY=' .env | cut -d= -f2-)" \
     "$(grep '^WEB_UTAMA_API_URL=' .env | cut -d= -f2-)/api/peserta/check-email?email=uji.tidak.ada@example.com"
   ```

   Benar **hanya** bila isinya memuat "Peserta tidak ditemukan" dan kodenya `404`. Kode lain
   (`000`, `401`, `403`, `429`, `500`, `503`, `3xx`) atau `404` tanpa kalimat itu: jangan lanjut.
5. Set `WEB_UTAMA_INTEGRASI=true`, lalu `php artisan config:cache`. Kolom "Web Utama" muncul di
   Data Sertifikasi.
6. Pendaftaran yang diterima selama integrasi mati: klik "Kirim ulang".

Label **"Belum dikirim" tidak berarti belum pernah dikirim** (kiriman Januari 2026 tidak tercatat di
kolom itu); keterangannya ada di bagian "Batasan yang diketahui" dokumen kontrak.

Untuk mematikan lagi: `WEB_UTAMA_INTEGRASI=false`, lalu `config:cache`.

## Batas unggahan (bukti persyaratan 2 MB per berkas)

Terukur lewat web di server 2026-12-27: `10M` dan `10M`, **sudah cukup**. Periksa lagi bila hosting atau
versi PHP berubah.

| Pengaturan | Minimal |
|---|---|
| `upload_max_filesize` | `3M` |
| `post_max_size` | `10M` |

`upload_max_filesize` sengaja di atas 2 MB, supaya berkas yang terlalu besar ditolak aplikasi dengan
pesan yang menyebut dokumennya. Peserta mengirim satu berkas per permintaan. Lima berkas sekaligus hanya
dikirim input manual admin dan formulir tanpa JavaScript; bila kelimanya hampir 2 MB, totalnya bisa
melewati 10M. Halaman input manual admin memperingatkan hal itu sebelum formulir dikirim. Dengan `12M`
kelimanya selalu muat.

Menu MultiPHP INI Editor tidak ada di akun hosting ini, dan `.user.ini` tidak berpengaruh saat dicoba.

- Periksa nilainya **lewat web**, bukan lewat terminal: keduanya bisa berbeda. Pakai file sementara
  bernama acak di folder `public/` berisi
  `<?php echo ini_get('upload_max_filesize'), ' ', ini_get('post_max_size');`, buka sekali, lalu hapus.
  Jangan meninggalkan halaman `phpinfo` di server.
- Periksa **lagi setelah tukar folder**. Setelan PHP yang disimpan di `.user.ini`, `php.ini`, atau
  `.htaccess` di folder aplikasi bisa tertinggal di folder lama. Bandingkan file-file itu
  (langkah 2 "Siapkan folder baru").
- Sesudah deploy, dengan akun uji: unggah satu berkas CONTOH sekitar 1,9 MB, muat ulang halaman, dan
  pastikan masih tersimpan. Coba juga input manual admin dengan lima berkas CONTOH sekitar 1,9 MB.

## Periksa setelah deploy

- Gambar di situs tetap tampil.
- File uji `.php` di `storage/app/public` menjawab **403**, lalu hapus file uji itu.
  Bila semua gambar di folder itu menjadi error 500, hapus blok `mod_mime` di
  `storage/app/public/.htaccess` (hosting tidak mengizinkan `RemoveHandler`).
- `/.env`, `/storage/`, dan `/vendor/` menjawab 403 atau 404.

## Cron (sekali saja)

Status pembayaran dicocokkan dengan Midtrans tiap 10 menit lewat scheduler Laravel:

```cron
* * * * * cd /path/ke/lsp && php artisan schedule:run >> /dev/null 2>&1
```

## `.env` yang wajib ada

Lihat `.env.example`. Di production:

- `MIDTRANS_SERVER_KEY` wajib; bila kosong aplikasi menolak jalan.
- `WEB_UTAMA_INTEGRASI`, `WEB_UTAMA_API_URL`, `APL_API_KEY`: baru diisi saat integrasi dinyalakan
  (lihat bagian "Integrasi ke web utama").
- `SEED_*_PASSWORD` hanya diisi saat `db:seed`, lalu dikosongkan lagi.
- `SESSION_SECURE_COOKIE=true`

## Server production

Diperiksa saat deploy 2026-12-11. `<user-cpanel>` adalah nama user cPanel (lihat `whoami` di Terminal).

| Hal | Nilai |
|---|---|
| Folder aplikasi = document root subdomain | `~/public_html/lsp.trilogikaedutama.id` |
| PHP CLI | 8.2 (`php` dan `/usr/local/bin/php`) |
| Composer | `~/bin/composer` (2.x) |
| Git ke repo ini | alias SSH `github-lsp`, kunci `~/.ssh/key_lsp_baru`, terdaftar sebagai **deploy key read-only** di repo |
| Cron LSP | `schedule:run` tiap menit (lihat di bawah) |

Hal yang perlu diketahui:

- Folder LSP berada **di dalam** `~/public_html`, yang merupakan aplikasi web utama.
  `~/public_html/lms.trilogikaedutama.id` adalah LMS. Folder `~/rilis-*`, `~/backup-deploy` dan
  `~/deploy-lama-*` milik LMS/web utama: jangan disentuh saat deploy LSP.
- Cron yang menjalankan `cd ~/public_html && ...` milik web utama, bukan LSP.
- `proc_open` dimatikan: pakai `composer install ... --no-scripts`, lalu `php artisan package:discover`.
- Tidak ada `rsync`. Shell (CageFS) tidak mendukung *process substitution* `<( ... )`: pakai file sementara.
- `uapi DomainInfo domains_data` yang dipotong dengan `paste` menyesatkan (urutan kunci). Untuk memastikan
  document root, pakai `uapi DomainInfo single_domain_data domain=lsp.trilogikaedutama.id`.
- Blok `Host github-lsp` di `~/.ssh/config` harus berada **di atas** `Host *`, karena `Host *` memakai
  kunci lain yang tidak punya akses ke repo ini. Uji dengan `ssh -T git@github-lsp`.
- Riwayat Git di server sebelum 2026-12-11 berasal dari repo lama dan tidak cocok dengan repo ini.
  Sejak 2026-12-11 folder aplikasi adalah clone repo ini, jadi deploy berikutnya cukup `git pull`
  atau tetap memakai tukar folder di bawah.

Cron yang terpasang untuk LSP:

```cron
* * * * * cd /home/<user-cpanel>/public_html/lsp.trilogikaedutama.id && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

Cek dengan `php artisan schedule:list`: `payments:sync-pending` harus terjadwal tiap 10 menit.

## Rilis dengan tukar folder

Cara ini dipakai pada deploy 2026-12-11. Kode baru disiapkan di folder terpisah selagi situs jalan,
lalu folder ditukar dalam masa maintenance 2-5 menit. Rollback cukup menukar folder kembali.

### 1. Backup (situs jalan)

```bash
cd ~/public_html/lsp.trilogikaedutama.id && mkdir -p ~/backup-lsp && chmod 700 ~/backup-lsp
TGL=$(date +%Y%m%d-%H%M) && echo $TGL > ~/backup-lsp/tag.txt

# File login MySQL sementara dari .env (tidak ditampilkan di layar). Hapus di akhir.
DB=$(php -r 'require "vendor/autoload.php"; $d=Dotenv\Dotenv::createArrayBacked(getcwd())->load(); file_put_contents(getenv("HOME")."/.my-lsp.cnf","[client]\nhost=".($d["DB_HOST"]??"localhost")."\nport=".($d["DB_PORT"]??3306)."\nuser=".$d["DB_USERNAME"]."\npassword=\"".$d["DB_PASSWORD"]."\"\n"); echo $d["DB_DATABASE"];') && chmod 600 ~/.my-lsp.cnf

mysqldump --defaults-extra-file=$HOME/.my-lsp.cnf --single-transaction --routines --no-tablespaces "$DB" | gzip > ~/backup-lsp/db-lsp-pra-deploy-$TGL.sql.gz
zcat ~/backup-lsp/db-lsp-pra-deploy-$TGL.sql.gz | tail -1     # wajib: "-- Dump completed on ..."

tar -czf ~/backup-lsp/storage-env-lsp-pra-deploy-$TGL.tar.gz storage/app .env public/image
crontab -l > ~/backup-lsp/crontab-$TGL.txt
```

Jangan memakai `umask 077` di shell yang sama dengan langkah clone: file hasil clone menjadi tidak
terbaca oleh web server. Bila sempat dipakai, jalankan `umask 022` dulu.

### 2. Siapkan folder baru (situs jalan)

```bash
git clone --branch main git@github-lsp:fawwazchaidir-bit/new-lsp.trilogikaedutama.git ~/lsp-baru
cp -p ~/public_html/lsp.trilogikaedutama.id/.env ~/lsp-baru/.env      # perlu sebelum artisan
cd ~/lsp-baru && composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
php artisan package:discover
php artisan migrate:status | grep -v " Ran"   # hanya membaca: daftar migrasi yang akan jalan
```

Jangan menjalankan `migrate` di `~/lsp-baru`: `.env`-nya masih menunjuk database live.

Bandingkan isi folder lama dan baru supaya tidak ada file server yang tertinggal (unggahan di
`public/`, `.well-known` milik AutoSSL, dan sebagainya):

```bash
OLD=~/public_html/lsp.trilogikaedutama.id; NEW=~/lsp-baru
ls -A $OLD | sort > /tmp/root-lama.txt; ls -A $NEW | sort > /tmp/root-baru.txt; diff /tmp/root-lama.txt /tmp/root-baru.txt
(cd $OLD/public && find . -path ./storage -prune -o \( -type f -o -type l \) -print | sort) > /tmp/pub-lama.txt
(cd $NEW/public && find . \( -type f -o -type l \) -print | sort) > /tmp/pub-baru.txt
comm -23 /tmp/pub-lama.txt /tmp/pub-baru.txt | grep -v '/error_log$'
```

Salin yang hanya ada di folder lama, lalu siapkan symlink dan `.env`. **Kecuali** `front/assets/images/ttd-ariska.png`: sengaja dihapus (Paket 13) dan tidak boleh disalin; sesudah rilis, alamatnya harus menjawab 404.

```bash
cp -a ~/public_html/lsp.trilogikaedutama.id/.well-known ~/lsp-baru/
ln -s "$HOME/public_html/lsp.trilogikaedutama.id/storage/app/public" ~/lsp-baru/public/storage
# Tambahkan atau ubah variabel .env baru di ~/lsp-baru/.env (lihat bagian ".env yang wajib ada").
```

Symlink sengaja memakai path final: setelah folder ditukar, symlink menunjuk `storage` milik folder baru.

### 3. Uji migrasi di database salinan (situs jalan)

Wajib bila ada migrasi baru. Database salinan dibuat dari backup langkah 1, lalu dihapus lagi.

```bash
cd ~/lsp-baru; TDB=<user-cpanel>_lspuji
UDB=$(grep -E '^DB_USERNAME=' .env | cut -d= -f2- | tr -d "\"'")
uapi Mysql create_database name=$TDB
uapi Mysql set_privileges_on_database user=$UDB database=$TDB privileges="ALL PRIVILEGES"

DB_DATABASE=$TDB php artisan migrate:status    # pengaman: harus "Migration table not found"
zcat ~/backup-lsp/db-lsp-pra-deploy-$(cat ~/backup-lsp/tag.txt).sql.gz | mysql --defaults-extra-file=$HOME/.my-lsp.cnf $TDB
DB_DATABASE=$TDB php artisan migrate --force
```

Bandingkan `SHOW CREATE TABLE` dan jumlah baris tabel yang disentuh migrasi antara database live dan
salinan. Perubahan tipe kolom yang tidak direncanakan (mis. `text` menjadi `varchar(255)`) adalah alasan
untuk berhenti. Setelah selesai: `uapi Mysql delete_database name=$TDB`.

Override `DB_DATABASE=...` hanya berlaku bila config belum di-cache (`bootstrap/cache/config.php` tidak
ada). Pengaman di atas memastikan perintah tidak menyentuh database live.

### 4. Tukar folder (maintenance)

```bash
OLD=~/public_html/lsp.trilogikaedutama.id; NEW=~/lsp-baru; TGL=$(cat ~/backup-lsp/tag.txt)
cd $OLD && php artisan down --retry=60 \
  && cp -a $OLD/storage/. $NEW/storage/ \
  && cp $NEW/deploy/storage-htaccess $NEW/storage/app/public/.htaccess \
  && cd ~ && mv $OLD ~/lsp-lama-$TGL && mv $NEW $OLD

cd ~/public_html/lsp.trilogikaedutama.id && php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:clear && php artisan up
```

`storage/` disalin, bukan dipindah: folder lama tetap utuh untuk rollback. File `storage/framework/down`
ikut tersalin, jadi folder baru juga dalam maintenance sampai `php artisan up`.

### 5. Periksa

```bash
for u in / /login /.env /vendor/autoload.php /storage/ /composer.json; do
  echo "$(curl -s -o /dev/null -w '%{http_code}' https://lsp.trilogikaedutama.id$u) $u"; done
# harapan: / dan /login 200; sisanya 403 atau 404

cd ~/public_html/lsp.trilogikaedutama.id
php -r 'file_put_contents("storage/app/public/uji-gambar.png", base64_decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=="));'
echo '<?php echo "BAHAYA";' > storage/app/public/uji-403.php
echo "gambar $(curl -s -o /dev/null -w '%{http_code}' https://lsp.trilogikaedutama.id/storage/uji-gambar.png)"   # harapan 200
echo "php    $(curl -s -o /dev/null -w '%{http_code}' https://lsp.trilogikaedutama.id/storage/uji-403.php)"     # harapan 403
rm -f storage/app/public/uji-gambar.png storage/app/public/uji-403.php

grep "^\[$(date +%F)" storage/logs/laravel.log | grep -c "\.ERROR"   # jumlah error hari ini
```

Uji gambar memakai file buatan sendiri: `storage/app/public` bisa saja tidak berisi gambar (sejak
2026-12-11 tanda tangan disimpan di disk private), sehingga meminta "gambar pertama yang ada" bisa
berujung ke `/storage/` dan menjawab 403 yang menyesatkan.

Lalu periksa di browser: login admin dan peserta, tanda tangan tampil di profil, PDF APL-01 terbuka,
halaman pembayaran terbuka (tanpa transaksi).

Terakhir hapus `~/.my-lsp.cnf` dan database salinan. Simpan `~/lsp-lama-<TGL>` dan `~/backup-lsp/`
sekitar seminggu, lalu hapus.

### Rollback

```bash
OLD=~/public_html/lsp.trilogikaedutama.id; TGL=$(cat ~/backup-lsp/tag.txt)
mv $OLD ~/lsp-gagal-$TGL && mv ~/lsp-lama-$TGL $OLD && cd $OLD && php artisan up
```

Database perlu dipulihkan dari `~/backup-lsp/db-lsp-pra-deploy-<TGL>.sql.gz` hanya bila migrasi rilis itu
tidak cocok dengan kode lama. Untuk migrasi 2026-12-09 (kolom `user_data` boleh kosong, kolom
sinkronisasi pembayaran) kode lama tetap jalan tanpa pemulihan database.
