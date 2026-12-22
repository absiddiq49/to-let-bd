<?php
use App\Http\Controllers\{ListingController, OtpController};
use Illuminate\Support\Facades\Route;

Route::view('/', 'login');
Route::view('/login', 'login')->name('login');
Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:5,10');
Route::post('/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:10,10');
Route::get('/listings', [ListingController::class, 'index']);
Route::post('/listings', [ListingController::class, 'store'])->middleware(['auth', 'throttle:5,60']);
