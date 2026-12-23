<?php

use App\Http\Controllers\{ListingController, OtpController, AdminController, AdminAuthController, VisitController, WantedPostController};
use App\Http\Middleware\RequireAdmin;
use Illuminate\Support\Facades\{Auth, Route};

Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::get('/wanted', [WantedPostController::class, 'index'])->name('wanted.index');
Route::get('/sitemap.xml', [ListingController::class, 'sitemap'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:5,10')->name('otp.send');
    Route::post('/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:10,10')->name('otp.verify');
    Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'password'])->middleware('throttle:5,10')->name('admin.password');
    Route::post('/admin/verify', [AdminAuthController::class, 'verify'])->middleware('throttle:10,10')->name('admin.verify');
});

Route::middleware('auth')->group(function () {
    Route::get('/post', [ListingController::class, 'create'])->name('listings.create');
    Route::get('/mine', [ListingController::class, 'mine'])->name('mine');
    Route::get('/saved', [ListingController::class, 'saved'])->name('saved');
    Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
    Route::post('/listings/{listing}/visit', [VisitController::class, 'store'])->middleware('throttle:10,60')->name('visits.store');
    Route::post('/visits/{visit}/respond', [VisitController::class, 'respond'])->name('visits.respond');

    Route::post('/wanted', [WantedPostController::class, 'store'])->middleware('throttle:10,60')->name('wanted.store');
    Route::post('/wanted/{wantedPost}/close', [WantedPostController::class, 'close'])->name('wanted.close');
    Route::delete('/wanted/{wantedPost}', [WantedPostController::class, 'destroy'])->name('wanted.destroy');

    Route::post('/listings', [ListingController::class, 'store'])->middleware('throttle:10,60')->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->middleware('throttle:20,60')->name('listings.update');
    Route::post('/listings/{listing}/rented', [ListingController::class, 'rented'])->name('listings.rented');
    Route::post('/listings/{listing}/renew', [ListingController::class, 'renew'])->middleware('throttle:10,60')->name('listings.renew');
    Route::post('/listings/{listing}/report', [ListingController::class, 'report'])->middleware('throttle:10,60')->name('listings.report');
    Route::post('/listings/{listing}/favorite', [ListingController::class, 'favorite'])->name('listings.favorite');
    Route::delete('/listings/{listing}/favorite', [ListingController::class, 'unfavorite'])->name('listings.unfavorite');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');

    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    })->name('logout');

    Route::prefix('admin')->name('admin.')->middleware(RequireAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/listings/{listing}', [AdminController::class, 'review'])->name('review');
        Route::post('/listings/{listing}/moderate', [AdminController::class, 'moderate'])->name('moderate');
        Route::post('/listings/{listing}/toggle-verify', [AdminController::class, 'toggleVerify'])->name('toggle-verify');
        Route::post('/listings/{listing}/toggle-feature', [AdminController::class, 'toggleFeature'])->name('toggle-feature');
        Route::post('/listings/{listing}/reports/{report}/resolve', [AdminController::class, 'resolve'])->name('resolve');
        Route::get('/wanted', [AdminController::class, 'wanted'])->name('wanted');
        Route::post('/wanted/{wantedPost}/status', [AdminController::class, 'wantedStatus'])->name('wanted.status');
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
    });
});
