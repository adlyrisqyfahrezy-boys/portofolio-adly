<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\NewsArticle;
use Illuminate\Contracts\View\View;

class MajorController extends Controller
{
    public function index(): View
    {
        $majors = Major::active()->get();

        return view('pages.majors.index', [
            'majors' => $majors,
            'totalClasses' => $majors->sum('class_count'),
        ]);
    }

    public function show(Major $major): View
    {
        abort_unless($major->is_active, 404);

        $facilities = $major->facilities()->get();
        $relatedNews = $major->newsArticles()->take(3)->get();

        if ($relatedNews->isEmpty()) {
            $relatedNews = NewsArticle::published()->latest('published_at')->take(3)->get();
        }

        $otherMajors = Major::active()
            ->whereKeyNot($major->getKey())
            ->get();

        return view('pages.majors.show', [
            'major' => $major,
            'facilities' => $facilities,
            'relatedNews' => $relatedNews,
            'otherMajors' => $otherMajors,
        ]);
    }
}
