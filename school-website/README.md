# Website Resmi SMKN 9 Kota Bekasi

Website company profile dan portal informasi publik **SMK Negeri 9 Kota Bekasi** berbasis Laravel 12, Tailwind CSS v4, Alpine.js, dan Filament 5 dengan rancangan visual **Biru Vokasi**.

## Ringkasan Proyek

- **36 halaman publik**: beranda, profil sekolah, sambutan kepala sekolah, akreditasi, konsentrasi keahlian (indeks + 3 detail: SIJA, DKV, Layanan Perbankan), fasilitas (indeks + 4 detail), berita & pengumuman (indeks + 18 artikel dengan slug lama dipertahankan), galeri foto (dengan lightbox), galeri video (YouTube click-to-load & tautan Instagram), kontak (formulir dengan penyimpanan database + notifikasi admin), serta halaman informatif `/spmb`.
- **Panel admin internal**: `/admin` berbasis Filament 5 untuk mengelola berita, konsentrasi keahlian, fasilitas, galeri, dan pesan kontak masuk.
- **Sumber data statistik**: Kemendikdasmen — Sekolah Kita (Semester Data 2026/2027 Gasal, diakses 5 Desember 2026) dan status akreditasi A oleh BAN-PDM (SK `104/BAN-PDM/SK/2024`, berlaku hingga 31 Desember 2029).

## Teknologi

- **Backend**: PHP 8.5, Laravel Framework `^12.0`
- **Admin Panel**: Filament `^5.0`
- **Frontend**: Blade, Tailwind CSS `^4.0`, Alpine.js `^3.17.6` + `@alpinejs/focus`, `@fontsource-variable/figtree`
- **Build Tool & Package Manager JS**: Vite `^7.0.7`, Bun (`1.4.5`)
- **Database**: MySQL (pengembangan/produksi), SQLite `:memory:` (konfigurasi default PHPUnit di `phpunit.xml`)
- **Testing & Code Style**: PHPUnit `^11.5.50`, Laravel Pint `^1.24`

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
bun install
bun run build
```

## Konfigurasi Database

Atur kredensial database pada file `.env` (jangan pernah menyertakan `.env` ke dalam commit Git). Contoh untuk MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_website
DB_USERNAME=root
DB_PASSWORD=
```

Setelah database siap, jalankan migrasi dan seeder data resmi sekolah:

```bash
php artisan migrate
php artisan db:seed
```

## Membuat Akun Admin

Seeder bawaan (`DatabaseSeeder`) membuat akun admin awal:

- **Email**: `admin@smkn9kotabekasi.sch.id`
- **Password**: `password` (segera ubah setelah login pertama)

Untuk membuat akun admin baru melalui Artisan CLI Filament:

```bash
php artisan make:filament-user
```

Panel admin dapat diakses melalui `/admin` atau `/login` (mengarahkan ke `/admin/login`).

## Menjalankan Aplikasi

Mode pengembangan (server Laravel + Vite HMR + queue/log sesuai script `composer dev`):

```bash
composer dev
```

Atau secara terpisah:

```bash
php artisan serve
bun run dev
```

Untuk build aset produksi:

```bash
bun run build
```

## Menjalankan Pengujian

```bash
php artisan test
```

Untuk memeriksa gaya penulisan kode PHP:

```bash
./vendor/bin/pint --test
```

## Dokumentasi Lanjutan

- [Struktur Proyek](docs/PROJECT_STRUCTURE.md)
- [Skema Database & Model](docs/DATABASE.md)
- [Panduan Admin](docs/ADMIN_GUIDE.md)
- [Status Pengembangan](docs/DEVELOPMENT_STATUS.md)
- [Panduan AI Agent](AGENTS.md)
