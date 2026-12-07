<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Major;
use App\Models\NewsArticle;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $majors = Major::active()->get();
        $facilities = Facility::active()->get();

        $featuredNews = NewsArticle::published()
            ->where('is_featured', true)
            ->where('category', '!=', NewsArticle::CATEGORY_PENGUMUMAN)
            ->latest('published_at')
            ->first()
            ?? NewsArticle::published()->latest('published_at')->first();

        $latestNews = NewsArticle::published()
            ->when($featuredNews, fn ($q) => $q->whereKeyNot($featuredNews->getKey()))
            ->latest('published_at')
            ->take(4)
            ->get();

        $latestPhotos = GalleryItem::photos()->take(3)->get();
        $latestVideos = GalleryItem::videos()->take(2)->get();

        $spmbAnnouncement = NewsArticle::published()
            ->where('category', NewsArticle::CATEGORY_PENGUMUMAN)
            ->where('slug', 'like', '%spmb%')
            ->latest('published_at')
            ->first();

        return view('pages.home', [
            'majors' => $majors,
            'facilities' => $facilities,
            'featuredNews' => $featuredNews,
            'latestNews' => $latestNews,
            'latestPhotos' => $latestPhotos,
            'latestVideos' => $latestVideos,
            'spmbAnnouncement' => $spmbAnnouncement,
        ]);
    }
}
