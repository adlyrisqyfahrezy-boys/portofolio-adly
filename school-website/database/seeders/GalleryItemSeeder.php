<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // 3 Photos
            [
                'title' => 'Pesantren Ekologi',
                'type' => GalleryItem::TYPE_PHOTO,
                'category' => 'Kegiatan Keagamaan & Lingkungan',
                'description' => "Kegiatan pesantren ekologi dengan tema GEMA SARE (Gerakan Melalui Agama untuk Alam Semesta Rapi dan Elok), dimulai pada 23 Februari 2026 dengan pembukaan, tadarus Al-Qur'an, siraman rohani, dan kebersihan lingkungan sekolah.",
                'image_path' => 'images/school/gallery/pesantren-ekologi.webp',
                'image_alt' => 'Dokumentasi kegiatan Pesantren Ekologi GEMA SARE di SMKN 9 Kota Bekasi',
                'is_published' => true,
                'published_at' => '2026-03-05 21:41:53',
                'sort_order' => 1,
            ],
            [
                'title' => 'PSAJ (Penilaian Sumatif Akhir Jenjang)',
                'type' => GalleryItem::TYPE_PHOTO,
                'category' => 'Akademik',
                'description' => 'Dokumentasi dan dukungan pelaksanaan Penilaian Sumatif Akhir Jenjang (PSAJ) bagi peserta didik kelas XII dan XIII SMKN 9 Kota Bekasi tahun 2026.',
                'image_path' => 'images/school/gallery/psaj-2026.webp',
                'image_alt' => 'Informasi dan dokumentasi pelaksanaan PSAJ kelas XII dan XIII SMKN 9 Kota Bekasi',
                'is_published' => true,
                'published_at' => '2026-03-05 21:24:29',
                'sort_order' => 2,
            ],
            [
                'title' => 'Marhaban Ya Ramadhan 1447 Hijriah',
                'type' => GalleryItem::TYPE_PHOTO,
                'category' => 'Hari Besar Keagamaan',
                'description' => 'Segenap keluarga besar SMKN 9 Kota Bekasi mengucapkan selamat menunaikan ibadah puasa Ramadan 1447 Hijriah.',
                'image_path' => 'images/school/gallery/ramadhan-1447h.webp',
                'image_alt' => 'Ucapan Marhaban Ya Ramadhan 1447 Hijriah dari SMKN 9 Kota Bekasi',
                'is_published' => true,
                'published_at' => '2026-03-06 18:45:14',
                'sort_order' => 3,
            ],

            // 7 Videos (2 YouTube + 5 Instagram Reels)
            [
                'title' => 'Kunjungan Industri DKV 2023',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Kunjungan Industri',
                'description' => 'Kunjungan industri jurusan Desain Komunikasi Visual Kelas XI SMKN 9 Kota Bekasi ke Gudskul Jagakarsa, Jakarta Selatan, mempelajari ekosistem seni rupa kontemporer, daur ulang plastik di Stuffo, serta studio cetak grafis di Grafis Huru Hara.',
                'video_platform' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=tl_oLk301mo',
                'embed_url' => 'https://www.youtube.com/embed/tl_oLk301mo',
                'is_published' => true,
                'published_at' => '2026-02-20 10:00:00',
                'sort_order' => 4,
            ],
            [
                'title' => 'Profil Jurusan Sistem Informasi, Jaringan dan Aplikasi',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Profil Program Keahlian',
                'description' => 'Profil konsentrasi keahlian SIJA SMKN 9 Kota Bekasi yang berdiri sejak 2019 dengan pembelajaran berbasis Proyek Kreatif, Praktik Kerja Lapangan (PKL), serta kolaborasi industri teknologi.',
                'video_platform' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=dyq5l7XmkSk',
                'embed_url' => 'https://www.youtube.com/embed/dyq5l7XmkSk',
                'is_published' => true,
                'published_at' => '2026-02-21 10:00:00',
                'sort_order' => 5,
            ],
            [
                'title' => 'Donor Darah: Setetes Darah, Sejuta Makna',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Kegiatan Sosial',
                'description' => 'Kegiatan donor darah di SMKN 9 Kota Bekasi bekerja sama dengan PMI sebagai wujud kepedulian sosial dan semangat kemanusiaan di lingkungan sekolah.',
                'video_platform' => 'instagram',
                'video_url' => 'https://www.instagram.com/reel/DUtAWukE_NE/',
                'embed_url' => 'https://www.instagram.com/reel/DUtAWukE_NE/embed',
                'is_published' => true,
                'published_at' => '2026-02-22 10:00:00',
                'sort_order' => 6,
            ],
            [
                'title' => 'SMKN 9 Kota Bekasi x Bright Education Indonesia',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Sosialisasi Karier',
                'description' => 'Dokumentasi kegiatan sosialisasi program Ausbildung Jerman bersama Bright Education Indonesia pada 4 Februari 2026.',
                'video_platform' => 'instagram',
                'video_url' => 'https://www.instagram.com/reel/DU0G5XmkRbi/',
                'embed_url' => 'https://www.instagram.com/reel/DU0G5XmkRbi/embed',
                'is_published' => true,
                'published_at' => '2026-02-23 10:00:00',
                'sort_order' => 7,
            ],
            [
                'title' => 'Pesantren Ekologi: Belajar Iman, Peduli Lingkungan',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Kegiatan Keagamaan & Lingkungan',
                'description' => 'Pesantren Ekologi di SMKN 9 Kota Bekasi menghubungkan nilai keagamaan dengan kepedulian lingkungan melalui penanaman pohon, pengelolaan sampah, dan pembiasaan hidup bersih.',
                'video_platform' => 'instagram',
                'video_url' => 'https://www.instagram.com/reel/DVNiauyEXTa/',
                'embed_url' => 'https://www.instagram.com/reel/DVNiauyEXTa/embed',
                'is_published' => true,
                'published_at' => '2026-02-24 10:00:00',
                'sort_order' => 8,
            ],
            [
                'title' => 'Menjaga Kebersihan, Menguatkan Keimanan',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Kegiatan Keagamaan & Lingkungan',
                'description' => 'Pembiasaan menjaga kebersihan diri, pakaian, dan lingkungan sebagai bagian dari penguatan karakter warga SMKN 9 Kota Bekasi.',
                'video_platform' => 'instagram',
                'video_url' => 'https://www.instagram.com/reel/DVSKBd0klBo/',
                'embed_url' => 'https://www.instagram.com/reel/DVSKBd0klBo/embed',
                'is_published' => true,
                'published_at' => '2026-02-25 10:00:00',
                'sort_order' => 9,
            ],
            [
                'title' => 'Tadarus: Bukan Sekadar Rutinitas, Tapi Jalan Menuju Takwa',
                'type' => GalleryItem::TYPE_VIDEO,
                'category' => 'Kegiatan Keagamaan',
                'description' => 'Kegiatan tadarus di SMKN 9 Kota Bekasi selama bulan Ramadan untuk menumbuhkan ketenangan, kedisiplinan, dan akhlak mulia.',
                'video_platform' => 'instagram',
                'video_url' => 'https://www.instagram.com/reel/DVW4Ct_E4i-/',
                'embed_url' => 'https://www.instagram.com/reel/DVW4Ct_E4i-/embed',
                'is_published' => true,
                'published_at' => '2026-02-26 10:00:00',
                'sort_order' => 10,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::updateOrCreate(['title' => $item['title'], 'type' => $item['type']], $item);
        }
    }
}
