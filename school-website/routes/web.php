<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpmbController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/sambutan-kepala-sekolah', [ProfileController::class, 'principal'])->name('profile.principal');
Route::get('/akreditasi', [ProfileController::class, 'accreditation'])->name('profile.accreditation');
Route::redirect('/profil/sambutan-kepala-sekolah', '/sambutan-kepala-sekolah', 301);
Route::redirect('/profil/akreditasi', '/akreditasi', 301);

Route::get('/konsentrasi-keahlian', [MajorController::class, 'index'])->name('majors.index');
Route::get('/konsentrasi-keahlian/{major:slug}', [MajorController::class, 'show'])->name('majors.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{facility:slug}', [FacilityController::class, 'show'])->name('facilities.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{newsArticle:slug}', [NewsController::class, 'show'])->name('news.show');

Route::redirect('/galeri', '/galeri/foto', 301);
Route::get('/galeri/foto', [GalleryController::class, 'photos'])->name('gallery.photos');
Route::get('/galeri/video', [GalleryController::class, 'videos'])->name('gallery.videos');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::get('/spmb', SpmbController::class)->name('spmb');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Internal login shortcut, excluded from public sitemap
Route::redirect('/login', '/admin/login')->name('login');
