<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Major;
use App\Models\NewsArticle;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            [
                'loc' => route('home'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('profile.index'),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('profile.principal'),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('profile.accreditation'),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('majors.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('facilities.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('news.index'),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('gallery.photos'),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('gallery.videos'),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('contact.index'),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            [
                'loc' => route('spmb'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ]);

        foreach (Major::active()->get() as $major) {
            $urls->push([
                'loc' => route('majors.show', $major),
                'lastmod' => $major->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ]);
        }

        foreach (Facility::active()->get() as $facility) {
            $urls->push([
                'loc' => route('facilities.show', $facility),
                'lastmod' => $facility->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ]);
        }

        foreach (NewsArticle::published()->latest('published_at')->get() as $article) {
            $urls->push([
                'loc' => route('news.show', $article),
                'lastmod' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ]);
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
