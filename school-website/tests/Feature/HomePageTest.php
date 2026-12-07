<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_all_official_school_sections(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<title>SMKN 9 Kota Bekasi — Sekolah Berbasis Digital dan Berbudaya Industri</title>', false);
        $response->assertSee('id="profil"', false);
        $response->assertSee('id="visi-misi"', false);
        $response->assertSee('id="sambutan"', false);
        $response->assertSee('id="konsentrasi-keahlian"', false);
        $response->assertSee('id="fasilitas"', false);
        $response->assertSee('id="berita"', false);
        $response->assertSee('id="galeri"', false);
        $response->assertSee('id="spmb"', false);
        $response->assertSee('id="kontak"', false);
        $response->assertSee('Mencetak Talenta');
        $response->assertSee('Siap Kerja');
        $response->assertSee('Siap Kuliah');
        $response->assertSee('917');
        $response->assertSee('41');
        $response->assertSee('Terakreditasi A');
        $response->assertSee('Sistem Informasi, Jaringan dan Aplikasi');
        $response->assertSee('Desain Komunikasi Visual');
        $response->assertSee('Layanan Perbankan');
        $response->assertSee('EducationalOrganization');
    }

    public function test_homepage_shows_the_verified_statistics_source_and_period(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertSee('Kemendikdasmen');
        $response->assertSee('Semester Data 2026/2027 Gasal');
        $response->assertSee('Diakses 5 Desember 2026');
        $response->assertSee('https://sekolah.data.kemendikdasmen.go.id/profil-sekolah/8E018BE0-FAC9-4240-8239-7B19083200F7', false);
        $response->assertSee('25 rombel');
        $response->assertSee('19 ruang kelas');
    }

    public function test_homepage_does_not_contain_unverified_or_placeholder_content(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertDontSee('SIMETRIS');
        $response->assertDontSee('Facebook');
        $response->assertDontSee('Prestasi Terkini');
        $response->assertDontSee('30+ sertifikasi BNSP');
        $response->assertDontSee('NineBot');
        $response->assertDontSee('href="#"', false);
    }

    public function test_every_fragment_link_on_the_homepage_has_a_matching_target(): void
    {
        $this->withoutVite();

        $html = $this->get('/')->getContent();

        preg_match_all('/href="#([^"]+)"/', $html, $links);
        preg_match_all('/id="([^"]+)"/', $html, $ids);

        $missingTargets = array_values(array_diff(array_unique($links[1]), array_unique($ids[1])));

        $this->assertSame([], $missingTargets, 'Terdapat tautan anchor tanpa target: '.implode(', ', $missingTargets));
    }

    public function test_homepage_uses_one_main_heading_and_meaningful_image_alternatives(): void
    {
        $this->withoutVite();

        $html = $this->get('/')->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), 'Halaman harus memiliki tepat satu heading utama.');

        preg_match_all('/<img\b[^>]*>/i', $html, $images);

        foreach ($images[0] as $image) {
            preg_match('/alt="([^"]*)"/i', $image, $alt);

            $this->assertNotEmpty(
                trim($alt[1] ?? ''),
                'Setiap gambar harus memiliki atribut alt yang bermakna: '.$image
            );
        }
    }
}
