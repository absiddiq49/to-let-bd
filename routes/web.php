<?php
use App\Http\Controllers\{ListingController, OtpController};
use Illuminate\Support\Facades\{Auth, Route};

Route::get('/', [ListingController::class, 'index']);
Route::view('/login', 'login')->name('login');
Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:5,10,send');
Route::post('/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:10,10,verify');
Route::middleware('auth')->group(function () {
    Route::view('/post', 'post');
    Route::get('/mine', [ListingController::class, 'mine']);
    Route::post('/listings', [ListingController::class, 'store'])->middleware('throttle:5,60,post');
    Route::post('/listings/{listing}/report', [ListingController::class, 'report'])->middleware('throttle:10,60,report');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy']);
    Route::post('/logout', function () { Auth::logout(); session()->invalidate(); session()->regenerateToken(); return redirect('/'); });
});
