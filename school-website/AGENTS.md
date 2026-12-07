# AGENTS.md — Panduan AI Agent (OpenCode & Developer Lanjutan)

Dokumen ini menjadi pegangan utama bagi AI Agent maupun developer yang melanjutkan pengembangan Website Company Profile SMKN 9 Kota Bekasi.

## 1. Stack & Versi Terpasang

- **PHP**: `8.5.4` (constraint `^8.2`)
- **Laravel**: `^12.0`
- **Filament**: `^5.0`
- **Tailwind CSS**: `^4.0` (`@tailwindcss/vite`)
- **Alpine.js**: `^3.17.6` + `@alpinejs/focus` `^3.17.6`
- **Font lokal**: `@fontsource-variable/figtree` `^5.3.0`
- **Build tool & JS package manager**: Bun (`1.4.5`), Vite `^7.0.7`
- **Database produksi/pengembangan**: MySQL (konfigurasi di `.env`, **jangan pernah membuka/menyentuh/meng-commit `.env`**)
- **Database pengujian (PHPUnit)**: SQLite `:memory:` (`phpunit.xml`)

## 2. Aturan Package Manager Frontend (Bun)

- **Wajib menggunakan `bun`**, bukan `npm` atau `yarn`, untuk instalasi paket dan build aset:
  - `bun install`
  - `bun run dev`
  - `bun run build`
- Lockfile yang digunakan adalah `bun.lock`.

## 3. Aturan Coding & Arsitektur

- Ikuti konvensi Laravel 12 dan Filament 5.
- **Jangan mengubah arsitektur dasar** (Blade + Tailwind CSS v4 + Alpine.js + Filament 5 + model/slug publik saat ini) tanpa alasan teknis yang jelas dan disetujui.
- **Jangan mengubah slug publik yang sudah ada** pada `/profil`, `/sambutan-kepala-sekolah`, `/akreditasi`, `/konsentrasi-keahlian/*`, `/fasilitas/*`, `/berita/*`, `/galeri/foto`, `/galeri/video`, `/kontak`, dan `/spmb`.
- Gunakan `App\Support\MediaUrl::resolve()` (atau method `imageUrl()`, `logoUrl()`, `coverImageUrl()` pada model) untuk seluruh URL gambar model agar aset bawaan (`public/images/school/...`) dan aset upload admin (`storage/app/public/...`) tetap konsisten.
- Hindari kode duplikat; ekstrak komponen Blade reusable di `resources/views/components/ui/` atau `resources/views/components/site/`.
- Gunakan ikon SVG inline melalui `<x-ui.icon />`, bukan icon font pihak ketiga.
- Hormati aturan konten terverifikasi:
  - Jangan menampilkan wordmark `SIMETRIS` (aset disimpan di `public/images/school/simetris-wordmark.png`) sampai dikonfirmasi resmi oleh sekolah.
  - Jangan menampilkan ikon/tautan `Facebook` atau tombol layanan eksternal dengan `href="#"` sebelum URL resmi terverifikasi.
  - Pertahankan atribusi sumber data Kemendikdasmen (Semester Data 2026/2027 Gasal) pada statistik sekolah.

## 4. Aturan Perubahan Database

- Setiap perubahan skema tabel wajib dibuat lewat file migration baru di `database/migrations/` (jangan mengedit migration lama yang sudah berjalan).
- Bila menambah data awal atau struktur kolom yang dibutuhkan halaman publik, perbarui seeder terkait secara idempoten (`updateOrCreate`) di `database/seeders/`.
- Setelah menambah/mengubah form di Filament untuk kolom array/JSON, gunakan `TagsInput` atau `Repeater`, bukan `Textarea`, dan pastikan model memiliki cast `'array'`.
- Untuk kolom `FileUpload` pada form edit agar tidak menghapus path aset seeder (`images/school/...`), pertahankan `->dehydrated(fn ($state): bool => filled($state))`.

## 5. Cara Menjalankan Pengujian & Linter

Selalu jalankan pengujian dan cek gaya kode setelah mengubah kode:

```bash
php artisan test
./vendor/bin/pint --test
```

Jika mengubah file Blade, CSS, atau JS, jalankan ulang build produksi agar `public/build/` selalu mutakhir:

```bash
bun run build
```

## 6. Aturan Git & Keamanan

- Jangan pernah membaca, memodifikasi, atau melakukan commit pada file `.env`.
- Jangan membuat repository Git baru di dalam folder `school-website/` (repository Git sudah berada di parent workspace).
- Saat melakukan commit, stage hanya file di dalam `school-website/` dan pastikan `.env` tidak ikut ter-stage.
