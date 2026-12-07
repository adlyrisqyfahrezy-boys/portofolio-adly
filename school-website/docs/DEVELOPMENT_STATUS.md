# Status Pengembangan

Pembaruan terakhir: 7 Desember 2026.

## Fitur Selesai & Teruji

1. **Fondasi Visual & Shell Global ("Biru Vokasi")**
   - Konfigurasi Tailwind CSS v4 dengan token warna resmi sekolah (`#0088D0`, `#005A8C`, `#F8F000`, `#0B1F33`, `#F6FAFD`, `#DCE8F2`) dan font lokal `@fontsource-variable/figtree`.
   - Layout publik, komponen UI reusable (`badge`, `breadcrumb`, `button`, `empty-state`, `icon`, `news-card`, `page-header`), header sticky dengan dropdown Profil & Galeri, mobile drawer ber-focus-trap, serta halaman 404.

2. **Database, Model, Seeder & Integrasi Frontend**
   - Migrasi dan model untuk `majors`, `facilities`, `news_articles`, `gallery_items`, `contact_messages`, dan `notifications`.
   - Seeder resmi berisi 3 konsentrasi keahlian, 4 fasilitas (dengan foto/deskripsi Taman, Lab SIJA, dan RPS DKV yang telah diperbaiki agar tidak tertukar), 18 artikel berita/prestasi/pengumuman dengan slug lama dipertahankan, 10 item galeri (3 foto + 7 video), dan 1 akun admin awal.
   - Helper `App\Support\MediaUrl` untuk menyatukan resolusi URL aset bawaan (`public/images/school/...`) dan file upload admin (`storage/app/public/...`).

3. **36 Halaman Publik & SEO**
   - Beranda 10 section dengan data statistik Kemendikdasmen Semester Data 2026/2027 Gasal (917 siswa, 41 guru, 25 rombel, 19 ruang kelas, luas tanah 9.601 m², Akreditasi A).
   - Profil Sekolah (`/profil`), Sambutan Kepala Sekolah (`/sambutan-kepala-sekolah`), dan Akreditasi (`/akreditasi`) lengkap dengan unduhan PDF sertifikat BAN-PDM 2024.
   - Konsentrasi Keahlian (`/konsentrasi-keahlian` dan 3 halaman detail).
   - Fasilitas (`/fasilitas` dan 4 halaman detail).
   - Berita (`/berita` dengan filter `?kategori=prestasi`/`pengumuman`, tanpa tag kosong, pagination mempertahankan filter, dan 18 halaman detail dengan `Article` JSON-LD serta Web Share API/copy link).
   - Galeri Foto (`/galeri/foto` dengan lightbox keyboard/ESC/panah/swipe) dan Galeri Video (`/galeri/video` dengan YouTube click-to-load tanpa autoplay dan tautan eksternal Instagram).
   - Kontak (`/kontak` dengan validasi, honeypot anti-spam, rate limiting, penyimpanan database, notifikasi admin, dan peta Google Maps lazy-load).
   - Halaman informatif SPMB (`/spmb`) tanpa formulir pendaftaran.
   - Sitemap XML dinamis (`/sitemap.xml`) mencakup seluruh 36 URL publik dan mengecualikan `/login` dan `/admin`.

4. **Autentikasi & CRUD Admin Panel (Filament 5)**
   - Autentikasi panel `/admin` dan redirect `/login` ke `/admin/login`.
   - CRUD penuh untuk `NewsArticle`, `Major`, `Facility`, `GalleryItem`, serta pengelolaan/tampilan pesan untuk `ContactMessage` dengan notifikasi database.

5. **Hasil Pengujian Terakhir**
   - `php artisan test`: **22 passed (588 assertions)** meliputi `Unit\ExampleTest`, `Feature\ExampleTest`, `Feature\HomePageTest`, `Feature\PublicPagesTest`, dan `Feature\AdminCrudTest`.
   - `bun run build`: build aset produksi Vite berhasil.

## Fitur Belum Selesai / Ditunda (Menunggu Verifikasi Resmi Sekolah)

- **Wordmark SIMETRIS**: Aset disimpan di `public/images/school/simetris-wordmark.png` namun sengaja tidak ditampilkan di header sampai dikonfirmasi resmi oleh pihak sekolah.
- **Tautan Facebook**: Disembunyikan sampai URL halaman Facebook resmi sekolah tervalidasi.
- **4 Kartu Link & Layanan (E-Learning, Perpustakaan Digital, BKK, Hubin)**: Disembunyikan sampai masing-masing URL layanan resmi tersedia.
- **Chatbot NineBot**: Ditunda agar halaman beranda tetap ringan.

## Bug / Catatan yang Diketahui

- **Notifikasi Email Kontak**: Saat ini notifikasi pesan kontak baru dikirim ke database notification panel admin (`notifications` table). Jika ingin mengirim email sungguhan ke inbox admin saat produksi, konfigurasi SMTP (`MAIL_MAILER`) pada `.env` server perlu diaktifkan dan kelas Mail/Notification email ditambahkan.
- **Data Statistik**: Statistik sekolah (917 siswa, 41 guru, 25 rombel, 19 ruang kelas, luas tanah 9.601 m²) bersumber dari `config/school.php` sesuai verifikasi Kemendikdasmen 5 Desember 2026; belum dibuat tabel pengaturan dinamis terpisah di admin.

## Pekerjaan Berikutnya (Rekomendasi untuk OpenCode)

1. Ubah password akun admin bawaan sebelum deploy ke produksi.
2. Tambahkan halaman pengaturan situs di Filament jika sekolah ingin mengubah statistik/kontak dari panel admin tanpa menyentuh `config/school.php`.
3. Aktifkan notifikasi email (SMTP) pada `ContactController` bila diperlukan pengiriman email ke staf tata usaha.
4. Uji end-to-end upload gambar fisik melalui browser pada halaman Create/Edit Filament untuk memastikan ukuran & kompresi gambar unggahan admin tetap optimal.
