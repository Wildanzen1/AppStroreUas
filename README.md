# Open Store — Project Akhir PBP

Website katalog aplikasi berbasis Laravel 13 dengan sistem autentikasi, katalog aplikasi, pencarian, ulasan, permintaan aplikasi, dan dashboard admin/user. Proyek ini mengintegrasikan materi front-end, back-end, dan database dari praktikum Pemrograman Berbasis Platform (PBP).

## Deskripsi Singkat

Open Store adalah marketplace aplikasi gratis. Pengguna dapat menjelajahi aplikasi, mencari berdasarkan nama/kategori/platform, melihat detail aplikasi, memberikan rating dan komentar, serta mengirim permintaan aplikasi baru. Admin mengelola aplikasi, kategori, permintaan pengguna, dan aplikasi yang ditampilkan pada tab Popular / Updated / Recently Added.

## Fitur Utama

1. **Autentikasi** — login dan register (Laravel Breeze), dengan role `user` dan `admin`.
2. **Katalog aplikasi** — carousel, tab Popular / Updated / Recently Added yang diatur admin, kartu aplikasi dengan link ke detail.
3. **Pencarian & auto suggest** — pencarian berdasarkan nama, filter kategori dan platform (Windows, Linux, Android, macOS), dropdown saran saat mengetik.
4. **Detail aplikasi** — logo, deskripsi, fitur utama, screenshot, link project, daftar download per platform, rating bintang GitHub yang diambil dari API GitHub (cache 1 jam), serta ulasan dengan rating dan komentar (harus login).
5. **Dashboard user** — profil (username dapat diubah, email hanya ditampilkan) dan permintaan aplikasi beserta statusnya.
6. **Dashboard admin** — statistik, kelola aplikasi (tambah/edit/hapus dengan upload logo & screenshot), kelola kategori, kelola permintaan aplikasi (Approve/Reject/Reopen), dan pengaturan featured apps.
7. **Keamanan** — middleware role, CSRF, validasi upload, hash password, dan proteksi transisi status request.

## Teknologi

- **Frontend:** HTML, CSS, Bootstrap 5, Bootstrap Icons
- **Backend:** PHP 8.3+, Laravel 13
- **Database:** SQLite (file `database/database.sqlite`)
- **Lainnya:** GitHub REST API untuk rating bintang, Laravel Breeze untuk autentikasi

## Cara Menjalankan

### 1. Clone repository

```bash
git clone https://github.com/Wildanzen1/AppStroreUas.git
cd AppStroreUas
```

### 2. Install dependensi

```bash
composer install
npm install
```

### 3. Siapkan environment

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan `APP_NAME`, `APP_URL`, dan koneksi database di `.env`. Proyek ini menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Buat file database jika belum ada:

```bash
# Windows PowerShell
New-Item -ItemType File -Path database\database.sqlite -Force
```

### 4. Migrasi & seeder

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
```

### 5. Jalankan server

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Akun demo

| Role | Email | Password |
|---|---|---|
| User | `user@appstore.test` | `User12345!` |
| Admin | `admin@appstore.test` | `Admin12345!` |

> Catatan: `.env` yang disertakan saat ini menggunakan `APP_ENV=production` dan `APP_DEBUG=false`. Untuk pengembangan, ubah `APP_DEBUG=true` lalu jalankan `php artisan config:clear`.

## Struktur Folder

```
AppStroreUas/
├── app/
│   ├── Http/Controllers/     # ApplicationController, Admin/*, User/*
│   └── Models/               # Application, Category, Review, AppRequest, dll.
├── database/
│   ├── migrations/           # Schema database
│   ├── seeders/              # Data awal aplikasi & user
│   └── database.sqlite       # Database SQLite
├── resources/views/          # Blade: store, auth, admin, user
├── routes/web.php            # Definisi route
├── public/css/               # Bootstrap, Bootstrap Icons, styles.css
└── README.md
```

## Kontributor



## Lisensi

Proyek ini dibuat untuk keperluan tugas akademik PBP. Laravel dan Bootstrap menggunakan lisensi MIT.
