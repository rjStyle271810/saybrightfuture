<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes (Backend/Admin routes live in routes/admin.php)
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/services', [FrontendController::class, 'services'])->middleware('module:services')->name('services.index');
Route::get('/services/accommodation-support', [FrontendController::class, 'accommodation'])->middleware('module:services')->name('services.accommodation');
Route::get('/services/cleaning', [FrontendController::class, 'cleaning'])->middleware('module:services')->name('services.cleaning');
Route::get('/our-approach', [FrontendController::class, 'approach'])->name('approach');
Route::get('/faqs', [FrontendController::class, 'faqs'])->middleware('module:faqs')->name('faqs');
Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/privacy', [FrontendController::class, 'privacy'])->name('privacy');
Route::get('/thank-you', [FrontendController::class, 'thankYou'])->name('thank-you');

Route::post('/contact', [FrontendController::class, 'submitEnquiry'])->name('enquiries.submit');
Route::post('/api/enquiries', [FrontendController::class, 'submitEnquiry'])->name('api.enquiries.submit');

Route::get('/blog', [FrontendController::class, 'blog'])->middleware('module:blog')->name('blog.index');
Route::get('/blog/{category}/{slug}', [FrontendController::class, 'articleCategorized'])->middleware('module:blog')->where(['category' => '[a-z0-9][a-z0-9-]*', 'slug' => '[a-z0-9][a-z0-9-]*'])->name('blog.show.categorized');
Route::get('/blog/{slug}', [FrontendController::class, 'article'])->middleware('module:blog')->where('slug', '[a-z0-9][a-z0-9-]*')->name('blog.show');
Route::get('/services/{category}/{slug}', [FrontendController::class, 'customServiceCategorized'])->middleware('module:services')->where(['category' => '[a-z0-9][a-z0-9-]*', 'slug' => '[a-z0-9][a-z0-9-]*'])->name('services.show.categorized');
Route::get('/services/{slug}', [FrontendController::class, 'customService'])->middleware('module:services')->where('slug', '[a-z0-9][a-z0-9-]*')->name('services.show');
Route::get('/{slug}', [FrontendController::class, 'customPage'])
    ->where('slug', '(?!login$|register$|forgot-password$|admin$)[a-z0-9][a-z0-9-]*')
    ->name('pages.show');
