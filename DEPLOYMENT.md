# Deploy Production (PHP only, tanpa npm)

## Perintah

```bash
composer install --no-dev --optimize-autoloader
# edit .env production (lihat bagian bawah)

php artisan key:generate --force
php artisan migrate --force

php artisan passport:keys          # kalau key belum ada; copy storage/oauth-*.key dari lokal juga boleh (chmod 600 private, 660 public)

# hanya kalau oauth_clients belum ada client personal_access di DB production:
php artisan passport:client --personal --name=Laravel --provider=users -n

php artisan storage:link            # wajib, public/storage tidak ikut git
php artisan optimize
```

Cek setelah deploy: `php artisan migrate:status`, `php artisan route:list`, buka `/up`.

- **Jangan jalankan `passport:install`** — migration OAuth sudah ada di `database/migrations/`; `passport:install` akan publish ulang migration dengan tanggal baru (bisa error tabel sudah ada) dan minta konfirmasi interaktif.
- **Tidak perlu `npm` / `npm run build`** — admin views pakai Tailwind via CDN; `@vite` hanya di `welcome.blade.php` (tidak dipakai).
- Admin default `AdminSeeder`: `admin@example.com` / `secret123` — jangan diluncurkan apa adanya; ganti password setelah seed, atau buat admin manual.
- Queue tidak dipakai (`ShouldQueue` tidak ada di `app/`); tidak ada scheduler di `routes/console.php`.

## `.env` yang diganti

| Key                                                                                                    | Production                                                                                                                              |
| ------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------- |
| `APP_ENV`                                                                                              | `production`                                                                                                                            |
| `APP_DEBUG`                                                                                            | `false`                                                                                                                                 |
| `APP_URL`                                                                                              | `https://domain-production` (dipakai link verifikasi email dan reset password)                                                          |
| `APP_NAME`                                                                                             | nama app                                                                                                                                |
| `APP_KEY`                                                                                              | `php artisan key:generate --force` (atau samakan dengan lokal jika data terenkripsi ikut di-copy)                                       |
| `DB_HOST` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`                                              | kredensial DB production                                                                                                                |
| `MAIL_HOST` / `MAIL_PORT` / `MAIL_USERNAME` / `MAIL_PASSWORD` / `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | SMTP production (catatan: `MAIL_ENCRYPTION` tidak dibaca Laravel 13, bisa dihapus)                                                      |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` / `GOOGLE_REDIRECT_URI`                                    | kredensial Google production; redirect URI harus `https://domain-production/api/auth/google/callback` dan didaftarkan di Google Console |
| `FRONTEND_URL`                                                                                         | **tambah baru** — URL frontend (`https://frontend-production`), dipakai untuk redirect Google `{FRONTEND_URL}/auth/callback?token=...` dan link login di halaman verifikasi & reset password |
| `LOG_LEVEL`                                                                                            | `error` atau `warning`                                                                                                                  |
| `SESSION_SECURE_COOKIE`                                                                                | `true` kalau HTTPS                                                                                                                      |
| `QUEUE_CONNECTION`                                                                                     | `sync` (atau tetap `database` tapi worker tidak perlu)                                                                                  |
| `MEDIA_DISK`                                                                                           | `s3` — disk untuk upload foto profil (Backblaze B2 / S3 compatible, bucket privat)                                                      |
| `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY`                                                          | keyID / applicationKey dari Backblaze B2 Application Key (bukan master key)                                                             |
| `AWS_DEFAULT_REGION`                                                                                   | region bucket B2, contoh `us-east-005`                                                                                                  |
| `AWS_BUCKET`                                                                                           | nama bucket B2 (boleh privat; foto dilayani lewat route `/media/{path}`)                                                               |
| `AWS_ENDPOINT`                                                                                         | `https://s3.<region>.backblazeb2.com`, contoh `https://s3.us-east-005.backblazeb2.com`                                                  |
| `AWS_USE_PATH_STYLE_ENDPOINT`                                                                          | `true`                                                                                                                                  |

## Auto Backup Database ke Google Drive

Mekanisme: cron GitHub Actions (`.github/workflows/database-backup.yml`, tiap hari 02:00 WIB) memanggil `POST /api/internal/backup/run` dengan header `X-Backup-Token`. Endpoint men-dump seluruh tabel MySQL (pure PHP, tanpa `mysqldump`), meng-gzip, upload ke Google Drive (folder privat), lalu menghapus backup lama di luar `BACKUP_RETENTION`.

### 1. Google Cloud (sekali saja)

1. Aktifkan **Google Drive API** di Google Cloud Console.
2. Buat **OAuth client ID** tipe *Web application* (atau pakai client Google login yang sudah ada), lalu tambahkan Authorized redirect URI: `http://localhost:8080/oauth2callback`.
3. Isi **OAuth consent screen**, lalu publish ke **In production** — di mode *Testing*, refresh token kedaluwarsa setelah 7 hari sehingga backup berhenti.
4. Di lokal, isi sementara `.env`: `GOOGLE_DRIVE_CLIENT_ID`, `GOOGLE_DRIVE_CLIENT_SECRET` (kalau kosong otomatis fallback ke `GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET`), lalu jalankan:

   ```bash
   php artisan backup:drive-auth
   ```

   Buka URL yang muncul, setujui akses, tempel kode/URL redirect → command menampilkan `GOOGLE_DRIVE_REFRESH_TOKEN`.

### 2. Secret Wasmer

Tambahkan di dashboard Wasmer (Settings → Secrets / Environment):

| Key | Isi |
| --- | --- |
| `BACKUP_TOKEN` | string acak panjang, mis. `openssl rand -hex 32` |
| `GOOGLE_DRIVE_CLIENT_ID` | OAuth client ID (opsional jika sama dengan `GOOGLE_CLIENT_ID`) |
| `GOOGLE_DRIVE_CLIENT_SECRET` | OAuth client secret (opsional) |
| `GOOGLE_DRIVE_REFRESH_TOKEN` | hasil langkah 1 |
| `GOOGLE_DRIVE_FOLDER_ID` | opsional; kalau kosong folder `Todo Database Backups` dibuat otomatis di My Drive |
| `BACKUP_RETENTION` | opsional, default `14` file terbaru |

Setelah menambah secret, redeploy atau jalankan `php artisan optimize` ulang agar config cache membaca env baru.

### 3. Secret GitHub Actions

Di repo GitHub → Settings → Secrets and variables → Actions, tambahkan:

- `APP_URL` — URL production, mis. `https://app.domain-kamu.com` (tanpa slash akhir)
- `BACKUP_TOKEN` — sama persis dengan secret Wasmer

Uji manual: tab **Actions** → **Database Backup** → **Run workflow**. Atau langsung:

```bash
curl -X POST "https://domain-production/api/internal/backup/run" \
  -H "Accept: application/json" \
  -H "X-Backup-Token: <BACKUP_TOKEN>"
```

Manual dari server/lokal: `php artisan backup:run` (opsional `--keep=30`).

### Restore

1. Download file `todo-db-YYYYMMDD-HHMMSS.sql.gz` dari folder Google Drive, lalu `gunzip`.
2. Import ke database:

   ```bash
   mysql -h <DB_HOST> -P <DB_PORT> -u <DB_USERNAME> -p <DB_DATABASE> < todo-db-YYYYMMDD-HHMMSS.sql
   ```

   (Koneksi ke database managed Wasmer wajib TLS; tambahkan `--ssl-mode=REQUIRED` bila perlu.) File SQL sudah berisi `DROP TABLE IF EXISTS` + `CREATE TABLE` + `INSERT`, dan `FOREIGN_KEY_CHECKS=0` selama restore.

Catatan: dump mencakup semua tabel (termasuk token/session), jadi jangan bagikan file backup dan jaga folder Drive tetap privat.

## Keamanan

- `.env` lokal berisi app password Gmail & Google client secret — jangan di-commit; sebaiknya rotate app password tersebut.
- `public/storage` symlink dan `storage/oauth-*.key` tidak ikut git — harus dibuat di server.

<!-- Wesmer -->

PASSPORT_PRIVATE_KEY_BASE64
base64 < storage/oauth-private.key | tr -d '\n'
PASSPORT_PUBLIC_KEY_BASE64
base64 < storage/oauth-public.key | tr -d '\n'
