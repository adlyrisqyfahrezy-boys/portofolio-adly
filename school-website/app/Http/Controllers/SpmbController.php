<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\NewsArticle;
use Illuminate\Contracts\View\View;

class SpmbController extends Controller
{
    public function __invoke(): View
    {
        $announcement = NewsArticle::published()
            ->where('category', NewsArticle::CATEGORY_PENGUMUMAN)
            ->where('slug', 'like', '%spmb%')
            ->latest('published_at')
            ->first();

        return view('pages.spmb', [
            'announcement' => $announcement,
            'majors' => Major::active()->get(),
        ]);
    }
}
