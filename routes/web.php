<?php

use App\Http\Controllers\admin\FaqController;
use App\Http\Controllers\admin\PackagePhasesController;
use App\Http\Controllers\admin\PackagesController;
use App\Http\Controllers\admin\PagesController;
use Illuminate\Support\Facades\Route;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use App\Models\Page;

Route::get('/', function () {
    $meta = Page::where('slug', '/')->first();

    return view('pages.guest.welcome', [
        'meta' => $meta,
    ]);
})->name('home');

Route::get('/faqs', function () {
    return view('pages.guest.faqs');
})->name('faqs');

Route::get('/flash-deals', function () {
    return view('pages.guest.flash-deal');
})->name('flash-deal');

Route::get('/track-order', function () {
    return view('pages.guest.track-order');
})->name('track-order');

Route::view('dashboard', 'dashboard')
    // ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::prefix('/admin')->name('admin.')->group(function () {
    Route::resource('/packages', PackagesController::class);
    Route::resource('/phases', PackagePhasesController::class);
});

Route::prefix('/site')->name('site.')->group(function () {
    Route::resource('/pages', PagesController::class);
    Route::resource('/faqs', FaqController::class);
});

Route::prefix('/settings')->name('settings.')->group(function () {

    Route::get('/', function () {
        try {
            $site = SiteSetting::firstOrCreate();
            return view('pages.admin.setting.edit', compact('site'));
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load site settings. Please try again.']);
        }
    })->name('index');

    Route::get('/email', function () {
        try {
            $email = EmailSetting::firstOrCreate();
            return view('pages.admin.setting.email.edit', compact('email'));
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load email settings. Please try again.']);
        }
    })->name('email');
});

Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('pages.guest.show', compact('page'));
})->name('page.show');

require __DIR__ . '/auth.php';
