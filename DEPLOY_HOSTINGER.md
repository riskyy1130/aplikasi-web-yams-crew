# Deploy SIPINJAM ke Hostinger (Shared / Cloud Hosting)

Panduan deploy Laravel SIPINJAM ke **Hostinger hPanel** dengan:

- **Database:** Supabase PostgreSQL
- **Hosting:** Shared / Cloud Hosting (SSH / Terminal hPanel)
- **Upload file:** disk lokal Hostinger (`storage/app/public`)

> Document root Hostinger (`public_html`) **tidak bisa diubah**. Karena itu
> aplikasi diletakkan di folder `laravel/` di luar document root, dan hanya
> isi `public/` yang di-upload ke `public_html/`. Dengan cara ini file
> `.env`, `vendor/`, dan `storage/` tidak pernah bisa diakses dari browser.

---

## 1. Prasyarat

Di hPanel → **Websites → Manage site**:

| Bagian | Pengaturan |
| --- | --- |
| **PHP Configuration** | PHP **8.3** atau lebih baru |
| **PHP Extensions** | Pastikan aktif: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd` |
| **PHP Options** | `memory_limit` ≥ 256M, `upload_max_filesize` ≥ 4M, `post_max_size` ≥ 5M |
| **Advanced → SSH Access** | Aktifkan (untuk menjalankan artisan) |
| **Advanced → Cron Jobs** | Opsional, untuk scheduler/queue |

Untuk mengambil nilai `memory_limit` dll dari `php.ini` repo, buat file
`public_html/.user.ini` dengan isi sama seperti `php.ini` jika opsi di hPanel
tidak tersedia.

---

## 2. Siapkan database Supabase

1. Buat project di [supabase.com](https://supabase.com).
2. Buka **Project Settings → Database → Connection string → Session pooler**.
3. Catat: host, port (`5432`), database (`postgres`), user, password.

> Gunakan **Session pooler (port 5432)**, **bukan** Transaction pooler
> (port 6543). Transaction pooler tidak mendukung `application_name` dan
> prepared statement yang dipakai Laravel, dan shared hosting umumnya
> tidak punya IP tetap untuk IPv6 direct connection.

---

## 3. Build paket di komputer lokal

```bash
bash scripts/deploy-hostinger.sh
```

Perintah ini akan:

1. `composer install --no-dev` (autoloader dioptimasi)
2. `npm ci && npm run build` (asset Vite)
3. Membuat `dist/deploy-latest.tar.gz` berisi:

```
laravel/                  # kode aplikasi
public_html/              # isi public/ + index.php Hostinger + .htaccess
.env.production.example   # contoh konfigurasi production
DEPLOY_HOSTINGER.md       # panduan ini
```

---

## 4. Upload ke Hostinger

### Cara A — File Manager / FTP (mudah)

1. Upload `dist/deploy-latest.tar.gz` ke folder domain, yaitu
   `~/domains/<domain-anda>/` (bukan ke dalam `public_html`).
2. Lewat File Manager, **Extract** arsip tersebut di folder itu sehingga
   terbentuk `~/domains/<domain-anda>/laravel` dan `public_html/`.
3. Pastikan isi `public_html` adalah `index.php`, `.htaccess`, `assets/`,
   `favicon.ico`, `robots.txt` — bukan folder `public/`.

### Cara B — SSH (lebih cepat)

```bash
ssh -p 65002 uXXXXXXX@ssh.hostinger.com   # cek port/user di hPanel

cd ~/domains/<domain-anda>
# unggah arsip dulu (scp / File Manager), lalu:
tar -xzf deploy-latest.tar.gz
ls    # laravel  public_html  ...
```

### Lokasi document root

Jika domain utama memakai `~/public_html`, sesuaikan saja: aplikasi di
`~/laravel` dan isi `public/` di `~/public_html`. Struktur relatif
`public_html/index.php` → `../laravel` tetap sama.

---

## 5. Konfigurasi environment

```bash
cd ~/domains/<domain-anda>/laravel

# Paket deploy sudah berisi env.hostinger dengan kredensial siap pakai
mv ../env.hostinger .env

# Sesuaikan URL domain
nano .env      # ubah APP_URL=https://domain-anda.com
```

Isi minimal (sudah terisi di `env.hostinger`):

```dotenv
APP_NAME=SIPINJAM
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=pgsql
DB_HOST=aws-1-ap-south-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.kvpbeizkdudqulzwftfx
DB_PASSWORD=<password Supabase>
DB_SSLMODE=require

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
UPLOAD_PUBLIC_DISK=public
UPLOAD_PRIVATE_DISK=local
```

Lalu generate key (kunci unik per server):

```bash
php artisan key:generate --force
```

---

## 6. Migrasi & seeding

> **Database Supabase project `kvpbeizkdudqulzwftfx` sudah dimigrasi dan
> di-seed.** Tabel (12) + data awal (3 ruangan, 4 user, 4 peminjaman) sudah
> ada. Jadi langkah ini **tidak perlu diulang** — cukup jalankan bila nanti
> ada migration baru.
>
> Akun demo (`UserSeeder`) password-nya `password` — segera ganti, atau
> buat admin sendiri:
>
> ```bash
> php artisan tinker
> >>> App\Models\User::where('email','admin@ruangkampus.test')->update(['password'=>bcrypt('password-baru')]);
> ```

```bash
php artisan migrate --force        # hanya jika ada migration baru
php artisan db:seed --force        # opsional
```

---

## 7. Symlink storage & optimasi

```bash
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

`storage:link` membuat `public_html/storage` → `laravel/storage/app/public`
sehingga foto ruangan dan avatar dapat ditampilkan.

Jika `storage:link` gagal (beberapa shared hosting membatasi symlink), buat
manual lewat File Manager: symlink `public_html/storage` ke
`../laravel/storage/app/public`.

---

## 8. Permission

```bash
chmod -R 775 storage bootstrap/cache
```

Jika terjadi error 500 saat upload, cek `laravel/storage/logs/laravel.log`.

---

## 9. Verifikasi

| URL | Ekspektasi |
| --- | --- |
| `https://domain-anda.com/up` | `200 OK` (health check Laravel) |
| `https://domain-anda.com/api/ping` | JSON `{"status":"ok", ...}` |
| `https://domain-anda.com` | redirect ke halaman daftar ruangan |
| `https://domain-anda.com/.env` | **403 / 404** |
| `https://domain-anda.com/storage/...` | file upload tampil |

Aktifkan **SSL** di hPanel dan pastikan `APP_URL` memakai `https://`.

---

## 10. Update deploy berikutnya

```bash
# Lokal
bash scripts/deploy-hostinger.sh

# Server
cd ~/domains/<domain-anda>
tar -xzf deploy-latest.tar.gz      # menimpa laravel/ dan public_html/
cd laravel
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

File `.env` tidak ikut dalam arsip, jadi aman tidak tertimpa.

---

## Catatan khusus SIPINJAM

- **Konfigurasi filesystem:** `config/filesystems.php` memakai `local`
  secara default dan hanya memakai `r2` bila variabel `VERCEL` diset
  (otomatis di Vercel). Di Hostinger cukup isi `FILESYSTEM_DISK=local`,
  `UPLOAD_PUBLIC_DISK=public`, dan `UPLOAD_PRIVATE_DISK=local` seperti di
  `.env.production.example` agar file upload tersimpan di disk Hostinger.
- **Queue:** `QUEUE_CONNECTION=database`. Tidak ada worker di shared
  hosting; aplikasi saat ini tidak memakai job/queue. Jika nanti dipakai,
  tambahkan Cron Job di hPanel:
  `cd ~/domains/<domain>/laravel && php artisan queue:work --stop-when-empty`
- **Scheduler:** belum ada task terjadwal. Jika ditambahkan, buat Cron Job
  per menit: `cd ~/domains/<domain>/laravel && php artisan schedule:run`.
- **Frontend React (`frontend/`)** adalah aplikasi terpisah dan tidak ikut
  deploy. Backend yang dipakai adalah Blade + Vite.
