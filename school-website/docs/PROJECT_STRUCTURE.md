# Struktur Proyek

Dokumentasi ini menjelaskan struktur folder, pembagian modul frontend publik dan panel admin internal, serta konvensi arsitektur pada proyek Website SMKN 9 Kota Bekasi.

## Struktur Direktori Utama

```text
school-website/
├── app/
│   ├── Filament/
│   │   └── Resources/          # Resource CRUD Filament 5 (5 modul konten & pesan)
│   ├── Http/
│   │   └── Controllers/        # Controller publik (Home, Profile, Major, Facility, News, Gallery, Contact, Spmb, Sitemap)
│   ├── Models/                 # Eloquent models (User, Major, Facility, NewsArticle, GalleryItem, ContactMessage)
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── Filament/
│   │       └── AdminPanelProvider.php
│   └── Support/
│       └── MediaUrl.php        # Helper tunggal untuk menyelesaikan URL aset public/ vs storage/
├── config/
│   └── school.php              # Data identitas statis resmi sekolah, statistik Kemendikdasmen, sambutan, akreditasi, dan tautan
├── database/
│   ├── migrations/             # Skema tabel Laravel, modul sekolah, dan notifications
│   └── seeders/
│       ├── data/
│       │   └── news_articles.json
│       ├── DatabaseSeeder.php
│       ├── FacilitySeeder.php
│       ├── GalleryItemSeeder.php
│       ├── MajorSeeder.php
│       └── NewsArticleSeeder.php
├── docs/                       # Dokumentasi teknis & panduan
├── public/
│   ├── documents/              # Dokumen resmi (sertifikat akreditasi PDF)
│   ├── images/school/          # Aset gambar resmi (WebP/PNG), termasuk aset cadangan simetris-wordmark.png
│   ├── robots.txt
│   └── storage -> ../storage/app/public
├── resources/
│   ├── css/app.css             # Token tema Biru Vokasi & utilitas komponen Tailwind v4
│   ├── js/app.js               # Inisialisasi Alpine.js (+ @alpinejs/focus) & scroll reveal observer
│   └── views/
│       ├── components/         # Layout public, header, footer, SEO, breadcrumb, badge, button, icon, news-card, empty-state
│       ├── errors/404.blade.php
│       ├── pages/              # Seluruh halaman publik (home, profile/*, majors/*, facilities/*, news/*, gallery/*, contact, spmb)
│       └── sitemap.blade.php
├── routes/
│   └── web.php                 # Seluruh rute publik + redirect /login ke /admin/login
└── tests/
    └── Feature/                # Pengujian HomePageTest, PublicPagesTest, AdminCrudTest, ExampleTest
```

## Pembagian Frontend Publik dan Admin

### 1. Frontend Publik (`app/Http/Controllers` + `resources/views/pages`)
Seluruh halaman publik memakai layout `resources/views/components/layouts/public.blade.php` yang memuat:
- SEO meta tag, canonical URL, OpenGraph, dan Twitter Card melalui `resources/views/components/seo.blade.php`.
- Navigasi sticky desktop (`>=1200px`) dengan dropdown Profil dan Galeri serta mobile drawer ber-focus-trap di `resources/views/components/site/header.blade.php`.
- Footer resmi di `resources/views/components/site/footer.blade.php`.
- Halaman-halaman publik tidak memuat tracker berat, tidak memakai autoplay video, dan memisahkan halaman `/spmb` sebagai informasi + tautan ke portal resmi SPMB Jawa Barat.

### 2. Panel Admin Internal (`app/Filament/Resources` + `AdminPanelProvider.php`)
- Dipasang pada path `/admin` dengan autentikasi Laravel melalui model `App\Models\User` yang mengimplementasikan `Filament\Models\Contracts\FilamentUser`.
- Menggunakan warna primer `#0088D0` dan mengaktifkan `databaseNotifications()` agar pesan yang masuk dari formulir `/kontak` muncul di notifikasi admin.
- Rute `/login` mengarahkan ke `/admin/login`; baik `/login` maupun `/admin` dikecualikan dari `/sitemap.xml` dan diblokir di `public/robots.txt`.

## Penjelasan Modul

| Modul | Controller | Model | View |
| :--- | :--- | :--- | :--- |
| Beranda | `HomeController` | `Major`, `Facility`, `NewsArticle`, `GalleryItem` | `pages/home.blade.php` |
| Profil, Sambutan & Akreditasi | `ProfileController` | `Major` | `pages/profile/{index,principal,accreditation}.blade.php` |
| Konsentrasi Keahlian | `MajorController` | `Major`, `NewsArticle` | `pages/majors/{index,show}.blade.php` |
| Fasilitas | `FacilityController` | `Facility`, `Major` | `pages/facilities/{index,show}.blade.php` |
| Berita & Pengumuman | `NewsController` | `NewsArticle` | `pages/news/{index,show}.blade.php` |
| Galeri Foto & Video | `GalleryController` | `GalleryItem` | `pages/gallery/{photos,videos}.blade.php` |
| Kontak | `ContactController` | `ContactMessage`, `User` | `pages/contact.blade.php` |
| SPMB (Informatif) | `SpmbController` | `Major`, `NewsArticle` | `pages/spmb.blade.php` |
| Sitemap XML | `SitemapController` | `Major`, `Facility`, `NewsArticle` | `sitemap.blade.php` |
