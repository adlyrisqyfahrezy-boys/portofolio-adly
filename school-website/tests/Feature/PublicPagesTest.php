<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\Major;
use App\Models\NewsArticle;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_36_public_pages_return_ok_and_have_valid_accessibility_basics(): void
    {
        $this->withoutVite();

        $urls = collect([
            '/',
            '/profil',
            '/sambutan-kepala-sekolah',
            '/akreditasi',
            '/konsentrasi-keahlian',
            '/fasilitas',
            '/berita',
            '/galeri/foto',
            '/galeri/video',
            '/kontak',
            '/spmb',
        ]);

        Major::active()->each(fn (Major $m) => $urls->push('/konsentrasi-keahlian/'.$m->slug));
        Facility::active()->each(fn (Facility $f) => $urls->push('/fasilitas/'.$f->slug));
        NewsArticle::published()->each(fn (NewsArticle $a) => $urls->push('/berita/'.$a->slug));

        $this->assertCount(36, $urls);

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();

            $html = $response->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), "Expected exactly 1 <h1> on {$url}");
            $this->assertStringNotContainsString('href="#"', $html, "Unexpected href='#' on {$url}");
            $this->assertStringNotContainsString('SIMETRIS', $html, "Unexpected SIMETRIS on {$url}");

            preg_match_all('/<img\b[^>]*>/i', $html, $images);
            foreach ($images[0] as $img) {
                preg_match('/alt="([^"]*)"/i', $img, $alt);
                $this->assertNotEmpty(trim($alt[1] ?? ''), "Missing alt on {$url}: {$img}");
            }
        }
    }

    public function test_sitemap_includes_all_36_public_urls_and_excludes_internal_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }

        $this->assertCount(36, $locs);
        $this->assertStringContainsString('/spmb', implode("\n", $locs));
        $this->assertStringContainsString('/galeri/foto', implode("\n", $locs));
        $this->assertStringContainsString('/galeri/video', implode("\n", $locs));
        $this->assertStringNotContainsString('/login', implode("\n", $locs));
        $this->assertStringNotContainsString('/admin', implode("\n", $locs));
    }

    public function test_profile_principal_and_accreditation_pages_show_verified_data_without_dev_notes(): void
    {
        $this->withoutVite();

        $profile = $this->get('/profil');
        $profile->assertOk();
        $profile->assertSee('20271648');
        $profile->assertSee('917 siswa');
        $profile->assertSee('25 rombel');
        $profile->assertSee('19 ruang');
        $profile->assertSee('9.601');
        $profile->assertDontSee('jika nanti kamu pindahkan ke database');
        $profile->assertDontSee('+/-700');

        $principal = $this->get('/sambutan-kepala-sekolah');
        $principal->assertOk();
        $principal->assertSee('Sri Maisaroh, S.Pd, M.Si');

        $accreditation = $this->get('/akreditasi');
        $accreditation->assertOk();
        $accreditation->assertSee('104/BAN-PDM/SK/2024');
        $accreditation->assertSee('31 Desember 2029');
        $accreditation->assertSee('Unduh Sertifikat PDF');
    }

    public function test_facilities_are_not_swapped_with_principal_office_content(): void
    {
        $this->withoutVite();

        foreach (['/fasilitas', '/fasilitas/taman', '/fasilitas/lab-sija', '/fasilitas/ruang-praktek-siswa-dkv', '/fasilitas/lapangan-sekolah'] as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertDontSee('Ruang Kepala Sekolah');
        }

        $this->get('/fasilitas/taman')->assertSee('images/school/facilities/taman.webp');
        $this->get('/fasilitas/lab-sija')->assertSee('images/school/facilities/lab-sija.webp');
        $this->get('/fasilitas/ruang-praktek-siswa-dkv')->assertSee('images/school/facilities/rps-dkv.webp');
    }

    public function test_news_filtering_and_pagination_preserve_query_and_article_schema(): void
    {
        $this->withoutVite();

        $prestasiPage1 = $this->get('/berita?kategori=prestasi');
        $prestasiPage1->assertOk();
        $prestasiPage1->assertSee('Prestasi');
        $prestasiPage1->assertSee('?kategori=prestasi&amp;page=2', false);

        $prestasiPage2 = $this->get('/berita?kategori=prestasi&page=2');
        $prestasiPage2->assertOk();

        $pengumuman = $this->get('/berita?kategori=pengumuman');
        $pengumuman->assertOk();
        $pengumuman->assertSee('SPMB SMKN 9 Kota Bekasi Tahun Pelajaran 2026/2027 Resmi Dibuka');

        $detail = $this->get('/berita/kelas-industri-sija');
        $detail->assertOk();
        $detail->assertSee('"@type":"Article"', false);
        $detail->assertSee('<link rel="canonical"', false);
    }

    public function test_gallery_videos_do_not_autoplay_and_youtube_is_click_to_load(): void
    {
        $this->withoutVite();

        $response = $this->get('/galeri/video');
        $response->assertOk();
        $response->assertSee('Putar Video YouTube');
        $response->assertSee('Tonton di Instagram');
        $response->assertDontSee('autoplay=1');
        $response->assertDontSee('<iframe', false);
    }

    public function test_spmb_page_is_informative_without_registration_form(): void
    {
        $this->withoutVite();

        $response = $this->get('/spmb');
        $response->assertOk();
        $response->assertSee('https://spmb.jabarprov.go.id/', false);
        $response->assertSee('https://spmb.jabarprov.go.id/tahapan-spmb', false);
        $response->assertSee('tidak menerima pendaftaran');
        $response->assertDontSee('<form', false);
    }

    public function test_contact_form_validates_saves_to_database_and_notifies_admin(): void
    {
        $this->withoutVite();

        $invalid = $this->post('/kontak', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);
        $invalid->assertSessionHasErrors(['name', 'email', 'message']);

        $valid = $this->post('/kontak', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'subject' => 'Informasi Kunjungan',
            'message' => 'Halo admin, saya ingin menanyakan jadwal kunjungan sekolah.',
            'website' => '',
        ]);

        $valid->assertRedirect(route('contact.index'));
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Informasi Kunjungan',
        ]);

        $admin = User::where('email', 'admin@smkn9kotabekasi.sch.id')->first();
        $this->assertNotNull($admin);
        $this->assertSame(1, $admin->notifications()->count());
    }

    public function test_contact_honeypot_ignores_bot_submissions(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy something right now!',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertRedirect(route('contact.index'));
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_unknown_route_renders_404_and_login_redirects_to_admin(): void
    {
        $this->withoutVite();

        $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
        $this->get('/login')->assertRedirect('/admin/login');
        $this->get('/galeri')->assertRedirect('/galeri/foto');
    }

    public function test_authenticated_admin_can_access_filament_dashboard_and_resources(): void
    {
        $admin = User::where('email', 'admin@smkn9kotabekasi.sch.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        foreach ([
            '/admin/news-articles',
            '/admin/majors',
            '/admin/facilities',
            '/admin/gallery-items',
            '/admin/contact-messages',
        ] as $adminRoute) {
            $this->actingAs($admin)->get($adminRoute)->assertOk();
        }
    }
}
