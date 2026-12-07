# Panduan Admin Panel

Panel admin dibangun menggunakan **Filament 5** pada rute `/admin` untuk mengelola konten website secara internal.

## 1. Login ke Admin Panel

1. Buka `/admin` (atau `/login` yang otomatis mengarahkan ke `/admin/login`).
2. Masukkan email dan password akun admin.
   - Akun bawaan hasil seeder (`DatabaseSeeder`):
     - Email: `admin@smkn9kotabekasi.sch.id`
     - Password: `password`
3. Untuk membuat akun admin baru dari terminal:
   ```bash
   php artisan make:filament-user
   ```

## 2. Mengelola Konten dan Fitur CRUD

Di sidebar panel admin tersedia 5 resource utama:

### A. News Articles (`/admin/news-articles`)
- **Tambah Berita**: Klik *New news article*, isi `Judul`, `Slug` (unik), pilih `Kategori` (`berita`, `prestasi`, atau `pengumuman`), tambahkan `Tag` bila perlu, isi `Ringkasan` dan `Isi Artikel` (Rich Editor), unggah gambar atau atur `Poster Rasio 4:5` jika gambar berbentuk poster potret, centang `Terbitkan`, lalu klik *Create*.
- **Ubah / Hapus**: Klik *Edit* pada baris tabel; tombol *Delete* tersedia di header halaman edit dan melalui aksi massal (*Bulk actions*).
- **Berita Utama**: Aktifkan toggle `Berita Utama` (`is_featured`) untuk menampilkan artikel sebagai sorotan utama di beranda dan indeks berita.

### B. Majors (`/admin/majors`)
- Mengelola data **Konsentrasi Keahlian** (SIJA, DKV, Layanan Perbankan), termasuk kompetensi, fasilitas pendukung, peluang karier, distribusi kelas per tingkat, mata pelajaran kejuruan/umum, serta URL portal jurusan.

### C. Facilities (`/admin/facilities`)
- Mengelola data **Fasilitas** sekolah, kategori, foto utama, deskripsi faktual, fungsi umum, relasi ke program keahlian, dan galeri foto tambahan.

### D. Gallery Items (`/admin/gallery-items`)
- **Foto**: Pilih tipe `Foto`, unggah gambar, isi alt text, kategori, dan deskripsi. Foto tampil pada halaman `/galeri/foto` lengkap dengan lightbox.
- **Video**: Pilih tipe `Video`, pilih platform (`YouTube` atau `Instagram`), lalu isi `URL Video Asli` dan `URL Embed` (contoh YouTube: `https://www.youtube.com/embed/{VIDEO_ID}`).

### E. Contact Messages (`/admin/contact-messages`)
- Menampilkan daftar pesan yang masuk dari formulir publik `/kontak`.
- Setiap pesan baru juga mengirimkan notifikasi database ke ikon lonceng notifikasi di pojok kanan atas dashboard admin.
- Klik *View* untuk membaca detail pesan atau *Edit* untuk menandai status `is_read` dan waktu baca `read_at`.

## 3. Catatan Penting Aset Media

- File yang diunggah melalui form Filament disimpan di `storage/app/public/uploads/...` dan disajikan melalui symlink `public/storage`. Pastikan perintah `php artisan storage:link` sudah dijalankan di server.
- Saat mengedit data hasil seeder tanpa mengganti gambar, biarkan kolom upload gambar kosong agar path gambar bawaan (`images/school/...`) tetap terjaga.
