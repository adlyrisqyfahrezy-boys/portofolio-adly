<?php

namespace Database\Seeders;

use App\Models\Major;
use App\Models\NewsArticle;
use Illuminate\Database\Seeder;

class NewsArticleSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/news_articles.json');
        $items = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $majorsBySlug = Major::pluck('id', 'slug');

        foreach ($items as $item) {
            $majorSlug = $item['major_slug'] ?? null;
            unset($item['major_slug']);

            $item['major_id'] = $majorSlug ? ($majorsBySlug[$majorSlug] ?? null) : null;
            $item['is_published'] = true;

            NewsArticle::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
