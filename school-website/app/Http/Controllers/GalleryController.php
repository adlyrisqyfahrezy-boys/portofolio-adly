<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function photos(): View
    {
        return view('pages.gallery.photos', [
            'photos' => GalleryItem::photos()->get(),
        ]);
    }

    public function videos(): View
    {
        return view('pages.gallery.videos', [
            'videos' => GalleryItem::videos()->get(),
        ]);
    }
}
