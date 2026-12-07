<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('kategori')->lower()->toString();
        $allowedCategories = [
            NewsArticle::CATEGORY_PRESTASI,
            NewsArticle::CATEGORY_PENGUMUMAN,
            NewsArticle::CATEGORY_BERITA,
        ];

        if (! in_array($category, $allowedCategories, true)) {
            $category = null;
        }

        $tag = trim($request->string('tag')->toString());
        $tag = $tag !== '' ? $tag : null;

        $publishedArticles = NewsArticle::published()->get(['id', 'category', 'tags']);

        $categoryCounts = [
            'all' => $publishedArticles->count(),
            NewsArticle::CATEGORY_PRESTASI => $publishedArticles->where('category', NewsArticle::CATEGORY_PRESTASI)->count(),
            NewsArticle::CATEGORY_PENGUMUMAN => $publishedArticles->where('category', NewsArticle::CATEGORY_PENGUMUMAN)->count(),
        ];

        // Only surface tags that actually belong to at least one published article.
        $availableTags = $publishedArticles
            ->flatMap(fn (NewsArticle $article) => $article->tags ?? [])
            ->filter(fn ($value) => filled($value))
            ->countBy()
            ->filter(fn (int $count) => $count > 0)
            ->sortDesc();

        if ($tag !== null && ! $availableTags->has($tag)) {
            $tag = null;
        }

        $featured = null;
        if (! $category && ! $tag && $request->integer('page', 1) === 1) {
            $featured = NewsArticle::published()
                ->where('is_featured', true)
                ->latest('published_at')
                ->first()
                ?? NewsArticle::published()->latest('published_at')->first();
        }

        $articles = NewsArticle::published()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($tag, fn ($q) => $q->whereJsonContains('tags', $tag))
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->getKey()))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.news.index', [
            'featured' => $featured,
            'articles' => $articles,
            'activeCategory' => $category,
            'activeTag' => $tag,
            'categoryCounts' => $categoryCounts,
            'availableTags' => $availableTags,
        ]);
    }

    public function show(NewsArticle $newsArticle): View
    {
        abort_unless($newsArticle->is_published && $newsArticle->published_at !== null, 404);

        $newsArticle->load('major');

        $related = NewsArticle::published()
            ->whereKeyNot($newsArticle->getKey())
            ->where(function ($q) use ($newsArticle) {
                $q->where('category', $newsArticle->category);
                if ($newsArticle->major_id) {
                    $q->orWhere('major_id', $newsArticle->major_id);
                }
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $extra = NewsArticle::published()
                ->whereKeyNot($newsArticle->getKey())
                ->whereNotIn('id', $related->pluck('id'))
                ->latest('published_at')
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        return view('pages.news.show', [
            'article' => $newsArticle,
            'related' => $related,
        ]);
    }
}
