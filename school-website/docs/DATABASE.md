# Struktur Database dan Model

Dokumen ini merangkum seluruh tabel database, relasi antar-tabel, serta model Eloquent yang digunakan pada aplikasi.

## Daftar Tabel

### 1. `users` (beserta `password_reset_tokens` dan `sessions`)
Migrasi bawaan Laravel (`0001_01_01_000000_create_users_table.php`) untuk autentikasi pengguna admin panel Filament.

### 2. `majors` (`2026_12_05_000001_create_majors_table.php`)
Menyimpan data konsentrasi keahlian sekolah (SIJA, DKV, Layanan Perbankan).
- Kolom kunci: `id`, `name`, `slug` (unik), `short_name`, `study_duration`, `tagline`, `summary`, `description`.
- Kolom JSON: `competencies`, `supporting_facilities`, `career_prospects`, `class_distribution`, `special_subjects`, `general_subjects`.
- Informasi akademik & media: `learning_focus`, `graduate_output`, `class_count`, `total_capacity`, `portal_url`, `logo_path`, `cover_image_path`, `is_active`, `sort_order`.

### 3. `facilities` (`2026_12_05_000002_create_facilities_table.php`)
Menyimpan sarana dan prasarana sekolah (Lapangan Sekolah, Ruang Praktek Siswa DKV, Lab SIJA, Taman).
- Kolom kunci: `id`, `major_id` (FK opsional ke `majors.id`, `nullOnDelete`), `name`, `slug` (unik), `category`, `summary`, `description`, `function_note`, `image_path`, `image_alt`, `gallery` (JSON), `is_active`, `sort_order`.

### 4. `news_articles` (`2026_12_05_000003_create_news_articles_table.php`)
Menyimpan berita, pengumuman, dan informasi prestasi sekolah.
- Kolom kunci: `id`, `major_id` (FK opsional ke `majors.id`, `nullOnDelete`), `title`, `slug` (unik), `category` (`berita` | `prestasi` | `pengumuman`, terindeks), `tags` (JSON), `summary`, `content` (HTML), `image_path`, `image_alt`, `image_width`, `image_height`, `is_poster`, `is_featured`, `is_published`, `author_name`, `published_at`.

### 5. `gallery_items` (`2026_12_05_000004_create_gallery_items_table.php`)
Menyimpan dokumentasi foto dan video sekolah.
- Kolom kunci: `id`, `title`, `type` (`photo` | `video`, terindeks), `category`, `description`, `image_path`, `image_alt`, `video_platform` (`youtube` | `instagram`), `video_url`, `embed_url`, `is_published`, `published_at`, `sort_order`.

### 6. `contact_messages` (`2026_12_05_000005_create_contact_messages_table.php`)
Menyimpan pesan yang dikirim pengunjung melalui halaman `/kontak`.
- Kolom kunci: `id`, `name`, `email`, `phone`, `subject`, `message`, `ip_address`, `user_agent`, `is_read`, `read_at`.

### 7. `notifications` (`2026_12_05_000006_create_notifications_table.php`)
Tabel standar notifikasi database Laravel/Filament untuk menyimpan notifikasi pesan kontak baru kepada user admin.

### 8. Tabel Sistem (`cache`, `jobs`)
Tabel bawaan Laravel untuk session, cache, dan antrean (`0001_01_01_000001_create_cache_table.php`, `0001_01_01_000002_create_jobs_table.php`).

## Relasi Database

- `majors` **1 — N** `facilities` (`Facility::major()` belongsTo `Major`; `Major::facilities()` hasMany `Facility`)
- `majors` **1 — N** `news_articles` (`NewsArticle::major()` belongsTo `Major`; `Major::newsArticles()` hasMany `NewsArticle`)
- `users` **1 — N** `notifications` (relasi polimorfik `Notifiable` bawaan Laravel)

## Penjelasan Model Eloquent

- **`App\Models\User`**: Mengimplementasikan `Filament\Models\Contracts\FilamentUser` (`canAccessPanel()` mengizinkan akses ke panel `admin`) dan menggunakan trait `Notifiable`.
- **`App\Models\Major`**: Route binding menggunakan `slug`. Menyediakan `scopeActive()`, relasi `facilities()`, `newsArticles()`, serta helper `logoUrl()` dan `coverImageUrl()`.
- **`App\Models\Facility`**: Route binding menggunakan `slug`. Menyediakan `scopeActive()`, relasi `major()`, dan helper `imageUrl()`.
- **`App\Models\NewsArticle`**: Route binding menggunakan `slug`. Menyediakan `scopePublished()`, konstanta kategori (`CATEGORY_BERITA`, `CATEGORY_PRESTASI`, `CATEGORY_PENGUMUMAN`), `categoryLabel()`, `readingMinutes()`, dan `imageUrl()`.
- **`App\Models\GalleryItem`**: Menyediakan `scopePublished()`, `scopePhotos()`, `scopeVideos()`, `youtubeId()`, `thumbnailUrl()`, dan `imageUrl()`.
- **`App\Models\ContactMessage`**: Menyimpan pesan pengunjung dengan cast boolean `is_read` dan datetime `read_at`.
