<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Filament\Resources\Facilities\Pages\EditFacility;
use App\Filament\Resources\GalleryItems\Pages\CreateGalleryItem;
use App\Filament\Resources\GalleryItems\Pages\EditGalleryItem;
use App\Filament\Resources\Majors\Pages\EditMajor;
use App\Filament\Resources\NewsArticles\Pages\CreateNewsArticle;
use App\Filament\Resources\NewsArticles\Pages\EditNewsArticle;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Major;
use App\Models\NewsArticle;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unauthenticated_users_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/news-articles')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('SMKN 9 Kota Bekasi');
    }

    public function test_admin_can_open_create_and_edit_pages_for_all_resources(): void
    {
        $admin = User::where('email', 'admin@smkn9kotabekasi.sch.id')->firstOrFail();
        $this->actingAs($admin);

        $major = Major::firstOrFail();
        $facility = Facility::firstOrFail();
        $article = NewsArticle::firstOrFail();
        $gallery = GalleryItem::firstOrFail();
        $contact = ContactMessage::create([
            'name' => 'Rani Wijaya',
            'email' => 'rani@example.com',
            'subject' => 'Tanya Info',
            'message' => 'Apakah ada informasi kunjungan industri?',
        ]);

        foreach ([
            '/admin/news-articles/create',
            "/admin/news-articles/{$article->getRouteKey()}/edit",
            '/admin/majors/create',
            "/admin/majors/{$major->getRouteKey()}/edit",
            '/admin/facilities/create',
            "/admin/facilities/{$facility->getRouteKey()}/edit",
            '/admin/gallery-items/create',
            "/admin/gallery-items/{$gallery->getRouteKey()}/edit",
            "/admin/contact-messages/{$contact->getRouteKey()}",
            "/admin/contact-messages/{$contact->getRouteKey()}/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_create_update_and_delete_news_article(): void
    {
        $admin = User::where('email', 'admin@smkn9kotabekasi.sch.id')->firstOrFail();
        $this->actingAs($admin);

        Livewire::test(CreateNewsArticle::class)
            ->fillForm([
                'title' => 'Pengumuman Uji CRUD Berita',
                'slug' => 'pengumuman-uji-crud-berita',
                'category' => 'pengumuman',
                'tags' => ['UjiCoba'],
                'summary' => 'Ringkasan uji coba CRUD berita sekolah.',
                'content' => '<p>Konten artikel uji coba CRUD dari panel admin.</p>',
                'is_published' => true,
                'author_name' => 'Admin Sekolah',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = NewsArticle::where('slug', 'pengumuman-uji-crud-berita')->first();
        $this->assertNotNull($created);

        Livewire::test(EditNewsArticle::class, ['record' => $created->getRouteKey()])
            ->fillForm([
                'title' => 'Pengumuman Uji CRUD Berita Diperbarui',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('news_articles', [
            'id' => $created->id,
            'title' => 'Pengumuman Uji CRUD Berita Diperbarui',
        ]);

        Livewire::test(EditNewsArticle::class, ['record' => $created->getRouteKey()])
            ->callAction('delete');

        $this->assertDatabaseMissing('news_articles', ['id' => $created->id]);
    }

    public function test_admin_can_update_major_facility_gallery_and_contact_message(): void
    {
        $admin = User::where('email', 'admin@smkn9kotabekasi.sch.id')->firstOrFail();
        $this->actingAs($admin);

        $major = Major::where('slug', 'layanan-perbankan')->firstOrFail();
        Livewire::test(EditMajor::class, ['record' => $major->getRouteKey()])
            ->fillForm(['tagline' => 'Operasional perbankan dan layanan keuangan modern.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('majors', [
            'id' => $major->id,
            'tagline' => 'Operasional perbankan dan layanan keuangan modern.',
        ]);

        $facility = Facility::where('slug', 'taman')->firstOrFail();
        Livewire::test(EditFacility::class, ['record' => $facility->getRouteKey()])
            ->fillForm(['summary' => 'Area taman dan kolam sekolah yang asri.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'summary' => 'Area taman dan kolam sekolah yang asri.',
        ]);

        Livewire::test(CreateGalleryItem::class)
            ->fillForm([
                'title' => 'Video Uji Galeri',
                'type' => 'video',
                'video_platform' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=tl_oLk301mo',
                'embed_url' => 'https://www.youtube.com/embed/tl_oLk301mo',
                'is_published' => true,
                'sort_order' => 99,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $gallery = GalleryItem::where('title', 'Video Uji Galeri')->firstOrFail();
        Livewire::test(EditGalleryItem::class, ['record' => $gallery->getRouteKey()])
            ->callAction('delete');

        $this->assertDatabaseMissing('gallery_items', ['id' => $gallery->id]);

        $contact = ContactMessage::create([
            'name' => 'Dina Marlina',
            'email' => 'dina@example.com',
            'message' => 'Mohon informasi jadwal layanan tata usaha.',
            'is_read' => false,
        ]);

        Livewire::test(EditContactMessage::class, ['record' => $contact->id])
            ->fillForm(['is_read' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('contact_messages', [
            'id' => $contact->id,
            'is_read' => true,
        ]);
    }
}
