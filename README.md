# WebPro Teknologi Informasi

Aplikasi manajemen produk dan varian yang dibangun menggunakan Laravel 12. 
Project ini merupakan praktikum untuk pembelajaran pemograman web.

## Daftar Isi
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Menjalankan Project](#menjalankan-project)
- [Struktur Project](#struktur-project)
- [Fitur Utama](#fitur-utama)

## Persyaratan Sistem

Sebelum menginstal project ini, pastikan sistem Anda memiliki:

- **PHP** 8.2 atau lebih tinggi
- **Composer** (dependency manager untuk PHP)
- **Node.js** & **npm** (untuk asset frontend)
- **Database** (SQLite, MySQL, atau PostgreSQL)
- **Git** (untuk version control)

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd webpro-teknologi-informasi
```

### 2. Install Dependencies PHP

```bash
composer install
```

Perintah ini akan mengunduh semua library PHP yang dibutuhkan sesuai dengan file `composer.json`.

### 3. Install Dependencies JavaScript

```bash
npm install
```

### 4. Setup File Konfigurasi

Copy file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Atau jika menggunakan Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

Perintah ini akan membuat application key unik untuk enkripsi data Anda.

### 6. Konfigurasi Database

Buka file `.env` dan sesuaikan konfigurasi database sesuai kebutuhan:

```env
DB_CONNECTION=sqlite
# Atau untuk MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=crud_webpro
# DB_USERNAME=root
# DB_PASSWORD=password
```

### 7. Jalankan Migrations

```bash
php artisan migrate
```

Perintah ini akan membuat semua table yang diperlukan di database.

### 8. Seed Database (Opsional)

Untuk mengisi database dengan data dummy:

```bash
php artisan db:seed
```

Atau untuk seeder tertentu:

```bash
php artisan db:seed --class=UserSeeder
```

## Konfigurasi

### Environment Variables

File `.env` berisi konfigurasi penting:

- **APP_NAME**: Nama aplikasi
- **APP_DEBUG**: Mode debug (true/false)
- **APP_URL**: URL aplikasi
- **DB_CONNECTION**: Jenis database yang digunakan
- **MAIL_***: Konfigurasi email

## Menjalankan Project

### Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

### Build Assets (Development)

Untuk mengcompile CSS dan JavaScript:

```bash
npm run dev
```

### Build Assets (Production)

```bash
npm run build
```

### Menjalankan Tests

```bash
php artisan test
```

Atau menggunakan Pest:

```bash
vendor/bin/pest
```

## Struktur Project

```
webpro-teknologi-informasi/
├── app/                          # Logika aplikasi
│   ├── Http/Controllers/         # Controllers
│   ├── Models/                   # Database models
│   │   ├── Product.php
│   │   ├── User.php
│   │   └── Variant.php
│   └── Providers/                # Service providers
├── database/                     # Database files
│   ├── migrations/               # Database migrations
│   ├── seeders/                  # Data seeders
│   └── factories/                # Model factories
├── resources/                    # Frontend resources
│   ├── css/                      # Stylesheet
│   ├── js/                       # JavaScript
│   └── views/                    # Blade templates
├── routes/                       # Route definitions
│   └── web.php                   # Web routes
├── storage/                      # File storage
├── tests/                        # Unit & Feature tests
├── .env                          # Environment variables
├── composer.json                 # PHP dependencies
└── package.json                  # Node dependencies
```

## Fitur Utama

- **Manajemen Produk**: CRUD operations untuk produk
- **Manajemen Varian**: Kelola varian produk
- **Autentikasi**: Sistem login untuk pengguna
- **Database Migrations**: Skema database yang terstruktur
- **Blade Templates**: Template engine yang powerful

## Troubleshooting

### Error: "SQLSTATE[HY000]: General error"

Pastikan file SQLite dapat ditulis:

```bash
php artisan db:create
```

### Port 8000 sudah digunakan

Gunakan port berbeda:

```bash
php artisan serve --port=8001
```

### Dependencies tidak terupdate

```bash
composer update
npm update
```

## License

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
