<?php

use App\Http\Controllers\Admin\AcfController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentationController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OptionsController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReorderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SectionPostController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/services', [FrontendController::class, 'services'])->middleware('module:services')->name('services.index');
Route::get('/services/accommodation-support', [FrontendController::class, 'accommodation'])->middleware('module:services')->name('services.accommodation');
Route::get('/services/cleaning', [FrontendController::class, 'cleaning'])->middleware('module:services')->name('services.cleaning');
Route::get('/our-approach', [FrontendController::class, 'approach'])->name('approach');
Route::get('/faqs', [FrontendController::class, 'faqs'])->middleware('module:faqs')->name('faqs');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/privacy', [FrontendController::class, 'privacy'])->name('privacy');
Route::get('/thank-you', [FrontendController::class, 'thankYou'])->name('thank-you');

Route::post('/contact', [FrontendController::class, 'submitEnquiry'])->name('enquiries.submit');
Route::post('/api/enquiries', [FrontendController::class, 'submitEnquiry'])->name('api.enquiries.submit');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::redirect('/login', '/admin/login');
Route::redirect('/register', '/admin/register');
Route::redirect('/forgot-password', '/admin/forgot-password');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/admin/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/admin/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', SearchController::class)->middleware('throttle:60,1')->name('search');
    Route::post('/reorder/{module}', ReorderController::class)->name('reorder');
    Route::get('/documentation', [DocumentationController::class, 'index'])->middleware('module:documentation')->name('documentation');

    // Superadmin Module Manager
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::put('/modules', [ModuleController::class, 'update'])->name('modules.update');

    // Inquiries / Leads
    Route::middleware('module:inquiries')->group(function () {
        Route::get('/inquiries/export', [InquiryController::class, 'exportCsv'])->name('inquiries.export');
        Route::post('/inquiries/{id}/restore', [InquiryController::class, 'restore'])->name('inquiries.restore');
        Route::delete('/inquiries/{id}/force-delete', [InquiryController::class, 'forceDelete'])->name('inquiries.force-delete');
        Route::post('/inquiries/empty-trash', [InquiryController::class, 'emptyTrash'])->name('inquiries.empty-trash');
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'updateStatus'])->name('inquiries.update-status');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    });

    // CMS Content - Pages
    Route::middleware('module:pages')->group(function () {
        Route::post('/pages/{id}/restore', [PageController::class, 'restore'])->name('pages.restore');
        Route::delete('/pages/{id}/force-delete', [PageController::class, 'forceDelete'])->name('pages.force-delete');
        Route::post('/pages/empty-trash', [PageController::class, 'emptyTrash'])->name('pages.empty-trash');
        Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
        Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
    });

    // Services
    Route::middleware('module:services')->group(function () {
        Route::post('/services/{id}/restore', [ServiceController::class, 'restore'])->name('services.restore');
        Route::delete('/services/{id}/force-delete', [ServiceController::class, 'forceDelete'])->name('services.force-delete');
        Route::post('/services/empty-trash', [ServiceController::class, 'emptyTrash'])->name('services.empty-trash');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/categories', [ServiceController::class, 'categories'])->middleware('module:services.categories')->name('services.categories');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    });

    // ACF Custom Fields (WordPress-style)
    Route::middleware('module:acf')->group(function () {
        Route::get('/acf-link-search', [AcfController::class, 'linkSearch'])->name('acf.link-search');
        Route::post('/acf/bulk-action', [AcfController::class, 'bulkAction'])->name('acf.bulk-action');
        Route::post('/acf/{acf}/duplicate', [AcfController::class, 'duplicate'])->name('acf.duplicate');
        Route::post('/acf/{acf}/move-field', [AcfController::class, 'moveField'])->name('acf.move-field');
        Route::post('/acf/{id}/restore', [AcfController::class, 'restore'])->name('acf.restore');
        Route::delete('/acf/{id}/force-delete', [AcfController::class, 'forceDelete'])->name('acf.force-delete');
        Route::patch('/acf/{acf}/toggle', [AcfController::class, 'toggleStatus'])->name('acf.toggle');
        Route::resource('acf', AcfController::class);
    });

    // ACF Global Options Pages
    Route::middleware('module:options')->group(function () {
        Route::post('/options/pages', [OptionsController::class, 'storePage'])->name('options.pages.store');
        Route::delete('/options/pages/{optionsPage}', [OptionsController::class, 'destroyPage'])->name('options.pages.destroy');
        Route::get('/options/{slug?}', [OptionsController::class, 'index'])->name('options.index');
        Route::post('/options/{slug?}', [OptionsController::class, 'update'])->name('options.update');
    });

    // FAQs
    Route::middleware('module:faqs')->group(function () {
        Route::post('/faqs/{id}/restore', [FaqController::class, 'restore'])->name('faqs.restore');
        Route::delete('/faqs/{id}/force-delete', [FaqController::class, 'forceDelete'])->name('faqs.force-delete');
        Route::post('/faqs/empty-trash', [FaqController::class, 'emptyTrash'])->name('faqs.empty-trash');
        Route::resource('faqs', FaqController::class)->except('show');
    });

    // Settings
    Route::patch('/content/{module}/{id}/quick-edit', [SectionPostController::class, 'quickEdit'])
        ->whereIn('module', ['pages', 'services', 'faqs', 'banners', 'testimonials', 'blog'])->whereNumber('id')->name('content.quick-edit');
    Route::post('/content/{module}/bulk-action', [SectionPostController::class, 'bulkAction'])
        ->whereIn('module', ['pages', 'services', 'faqs', 'banners', 'testimonials', 'blog'])->name('content.bulk-action');
    Route::patch('/content/{module}/{id}/toggle-trending', [SectionPostController::class, 'toggleTrending'])
        ->whereIn('module', ['services', 'faqs', 'testimonials', 'blog'])->whereNumber('id')->name('content.toggle-trending');

    // Taxonomy Terms (Categories & Tags Engine with ACF Integration)
    Route::get('/terms', [TermController::class, 'index'])->name('terms.index');
    Route::post('/terms', [TermController::class, 'store'])->name('terms.store');
    Route::get('/terms/{term}/edit', [TermController::class, 'edit'])->whereNumber('term')->name('terms.edit');
    Route::put('/terms/{term}', [TermController::class, 'update'])->whereNumber('term')->name('terms.update');
    Route::delete('/terms/{term}', [TermController::class, 'destroy'])->whereNumber('term')->name('terms.destroy');
    Route::get('/terms/{taxonomy}', [TermController::class, 'indexTaxonomy'])->name('terms.taxonomy');

    // Blog Categories & Tags
    Route::middleware('module:blog.categories')->group(function () {
        Route::get('/blog/categories', [BlogCategoryController::class, 'index'])->name('blog.categories');
        Route::post('/blog/categories', [BlogCategoryController::class, 'store'])->name('blog.categories.store');
        Route::get('/blog/categories/{category}/edit', [BlogCategoryController::class, 'edit'])->name('blog.categories.edit');
        Route::put('/blog/categories/{category}', [BlogCategoryController::class, 'update'])->name('blog.categories.update');
        Route::delete('/blog/categories/{category}', [BlogCategoryController::class, 'destroy'])->name('blog.categories.destroy');
        Route::post('/blog/categories/quick-create', [BlogCategoryController::class, 'quickCreate'])->name('blog.categories.quick-create');
    });

    Route::middleware('module:blog.tags')->group(function () {
        Route::get('/blog/tags', [BlogTagController::class, 'index'])->name('blog.tags');
        Route::post('/blog/tags', [BlogTagController::class, 'store'])->name('blog.tags.store');
        Route::get('/blog/tags/{tag}/edit', [BlogTagController::class, 'edit'])->name('blog.tags.edit');
        Route::put('/blog/tags/{tag}', [BlogTagController::class, 'update'])->name('blog.tags.update');
        Route::delete('/blog/tags/{tag}', [BlogTagController::class, 'destroy'])->name('blog.tags.destroy');
        Route::get('/blog/tags/popular', [BlogTagController::class, 'popular'])->name('blog.tags.popular');
    });

    foreach (['banners', 'testimonials', 'blog'] as $module) {
        Route::middleware("module:{$module}")->group(function () use ($module) {
            Route::patch("/{$module}/{id}/restore", [SectionPostController::class, 'restore'])->whereNumber('id')->name("{$module}.restore");
            Route::resource($module, SectionPostController::class)->parameters([$module => 'id'])->except('show');
        });
    }

    Route::middleware('module:settings')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Media Library & File Manager
    Route::middleware('module:media')->group(function () {
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/bulk', [MediaController::class, 'bulkDestroy'])->name('media.bulk-destroy');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
        Route::patch('/media/{id}/restore', [MediaController::class, 'restore'])->whereNumber('id')->name('media.restore');
    });
    Route::get('/media/{media}/crop', [MediaController::class, 'crop'])->name('media.crop');
    Route::post('/media/{media}/crop', [MediaController::class, 'cropSave'])->name('media.crop-save');

    // Navigation Menus
    Route::middleware('module:menus')->group(function () {
        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
        Route::post('/menus/{menu}/items', [MenuController::class, 'addItem'])->name('menus.add-item');
        Route::delete('/menus/items/{item}', [MenuController::class, 'removeItem'])->name('menus.remove-item');
    });

    // User Profile & Account Settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/appearance', [ProfileController::class, 'updateAppearance'])->name('profile.appearance');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});


Route::get('/blog', [FrontendController::class, 'blog'])->middleware('module:blog')->name('blog.index');
Route::get('/blog/{category}/{slug}', [FrontendController::class, 'articleCategorized'])->middleware('module:blog')->where(['category' => '[a-z0-9][a-z0-9-]*', 'slug' => '[a-z0-9][a-z0-9-]*'])->name('blog.show.categorized');
Route::get('/blog/{slug}', [FrontendController::class, 'article'])->middleware('module:blog')->where('slug', '[a-z0-9][a-z0-9-]*')->name('blog.show');
Route::get('/services/{category}/{slug}', [FrontendController::class, 'customServiceCategorized'])->middleware('module:services')->where(['category' => '[a-z0-9][a-z0-9-]*', 'slug' => '[a-z0-9][a-z0-9-]*'])->name('services.show.categorized');
Route::get('/services/{slug}', [FrontendController::class, 'customService'])->middleware('module:services')->where('slug', '[a-z0-9][a-z0-9-]*')->name('services.show');
Route::get('/{slug}', [FrontendController::class, 'customPage'])->where('slug', '[a-z0-9][a-z0-9-]*')->name('pages.show');