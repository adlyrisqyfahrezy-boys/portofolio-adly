<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Major;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $sija = Major::where('slug', 'sistem-informasi-jaringan-dan-aplikasi')->first();
        $dkv = Major::where('slug', 'desain-komunikasi-visual')->first();

        $facilities = [
            [
                'slug' => 'lapangan-sekolah',
                'major_id' => null,
                'name' => 'Lapangan Sekolah',
                'category' => 'Olahraga & Kebugaran',
                'summary' => 'Lapangan basket multifungsi untuk pembelajaran PJOK, latihan ekstrakurikuler, dan kegiatan sekolah.',
                'description' => 'Lapangan basket multifungsi sekolah ini mendukung kegiatan olahraga harian, pembelajaran PJOK, serta latihan ekstrakurikuler. Permukaan lapangan rapi dengan garis lapangan yang jelas, area luas, dan lingkungan yang aman serta nyaman. Lapangan juga dapat dipakai untuk kegiatan olahraga bersama dan event sekolah sesuai jadwal penggunaan.',
                'function_note' => 'Pembelajaran PJOK, olahraga harian, latihan ekstrakurikuler, dan kegiatan bersama warga sekolah.',
                'image_path' => 'images/school/facilities/lapangan-sekolah.webp',
                'image_alt' => 'Lapangan olahraga multifungsi SMKN 9 Kota Bekasi',
                'gallery' => [
                    [
                        'path' => 'images/school/facilities/lapangan-sekolah.webp',
                        'alt' => 'Lapangan basket multifungsi SMKN 9 Kota Bekasi',
                        'caption' => 'Lapangan basket multifungsi',
                    ],
                    [
                        'path' => 'images/school/facilities/lapangan-sekolah-2.webp',
                        'alt' => 'Area lapangan upacara dan olahraga SMKN 9 Kota Bekasi',
                        'caption' => 'Area lapangan olahraga dan kegiatan sekolah',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'ruang-praktek-siswa-dkv',
                'major_id' => $dkv?->id,
                'name' => 'Ruang Praktek Siswa DKV',
                'category' => 'Kejuruan & Industri',
                'summary' => 'Ruang praktik kejuruan untuk pembelajaran dan produksi karya Desain Komunikasi Visual.',
                'description' => 'Ruang Praktek Siswa DKV digunakan untuk kegiatan pembelajaran praktik kejuruan peserta didik konsentrasi keahlian Desain Komunikasi Visual.',
                'function_note' => 'Kegiatan praktik desain, produksi karya visual, dan pembelajaran berbasis proyek peserta didik DKV.',
                'image_path' => 'images/school/facilities/rps-dkv.webp',
                'image_alt' => 'Gedung Ruang Praktek Siswa Desain Komunikasi Visual SMKN 9 Kota Bekasi',
                'gallery' => [
                    [
                        'path' => 'images/school/facilities/rps-dkv.webp',
                        'alt' => 'Tampak depan gedung Ruang Praktek Siswa DKV SMKN 9 Kota Bekasi',
                        'caption' => 'Gedung Ruang Praktek Siswa DKV',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'lab-sija',
                'major_id' => $sija?->id,
                'name' => 'Lab SIJA',
                'category' => 'Infrastruktur & Teknologi',
                'summary' => 'Laboratorium praktik komputer, jaringan, dan pengembangan aplikasi konsentrasi keahlian SIJA.',
                'description' => 'Lab SIJA merupakan ruang praktik komputer dan jaringan yang mendukung pembelajaran peserta didik konsentrasi keahlian Sistem Informasi, Jaringan dan Aplikasi.',
                'function_note' => 'Praktik komputer, administrasi jaringan, pemrograman, serta kegiatan sertifikasi dan lomba keahlian teknologi informasi.',
                'image_path' => 'images/school/facilities/lab-sija.webp',
                'image_alt' => 'Peserta didik dan guru melaksanakan praktik komputer di Lab SIJA SMKN 9 Kota Bekasi',
                'gallery' => [
                    [
                        'path' => 'images/school/facilities/lab-sija.webp',
                        'alt' => 'Kegiatan praktik peserta didik di Lab SIJA SMKN 9 Kota Bekasi',
                        'caption' => 'Pembelajaran praktik komputer dan jaringan di Lab SIJA',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'taman',
                'major_id' => null,
                'name' => 'Taman',
                'category' => 'Lingkungan Sekolah',
                'summary' => 'Area taman dan kolam sekolah yang menjaga keasrian serta kenyamanan lingkungan belajar.',
                'description' => 'Area taman sekolah dengan kolam dan tanaman hias yang mendukung suasana belajar yang asri, bersih, dan nyaman bagi warga sekolah.',
                'function_note' => 'Penataan lingkungan hijau sekolah, ruang terbuka asri, dan pembiasaan kepedulian lingkungan.',
                'image_path' => 'images/school/facilities/taman.webp',
                'image_alt' => 'Area taman dan kolam sekolah SMKN 9 Kota Bekasi',
                'gallery' => [
                    [
                        'path' => 'images/school/facilities/taman.webp',
                        'alt' => 'Taman dan kolam di lingkungan SMKN 9 Kota Bekasi',
                        'caption' => 'Area taman dan kolam sekolah',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }
    }
}
