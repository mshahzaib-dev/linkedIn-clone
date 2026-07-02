<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════
//  AUTH ROUTES
// ══════════════════════════════════════
// Route::get('/', fn() => view('auth.login'))->name('home');

Route::controller(AuthController::class)->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/register', 'index')->name('register');
        Route::get('/register', 'index')->name('register');
        Route::get('/forget-password',  'showForgetPasswordForm')->name('password.request');
        Route::get('/forget-password',  'showForgetPasswordForm')->name('password.request');
        Route::get('/login', 'loginForm')->name('login');
        Route::get('/forget-password',  'showForgetPasswordForm')->name('password.request');
    });
    Route::middleware('auth')->group(function () {

        Route::post('/logout', 'logout')->name('logout');
    });
    Route::post('/register', 'register')->name('register.store');
    Route::get('/email/verify/{id}/{hash}', 'verify')->middleware(['signed'])->name('verification.verify');
    Route::post('/login', 'loginStore')->name('login.store');
    Route::post('/forget-password',  'codeSend')->name('code.send');
    Route::get('/verify-code',  'codeVerify')->name('code.verify');
    Route::post('/check-code',  'codeCheck')->name('code.Check');
    Route::get('/reset-password',  'resetPassword')->name('reset-password');
    Route::post('/update-password',  'updatePassword')->name('update-password');
});
Route::controller(SocialController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('google.login');
    Route::get('/auth/google/callback', 'callback')->name('google.callback');
});
// // // Email Verification Routes
// Route::get('/email/verify', function () {
//     return view('auth.verify-email');
// })->middleware('auth')->name('verification.notice');

Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return redirect()->route('feed');
    }
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');



// ══════════════════════════════════════
//  APP ROUTES
// ══════════════════════════════════════


Route::controller(ProfileController::class)->middleware('auth')->group(function () {
    Route::get('/feed', 'feed')->name('feed');
    Route::prefix('/profile')->name('profile.')->group(function () {
        Route::get('/me', 'show')->name('show');
        Route::post('/store', 'store')->name('store');
        Route::post('/cover_image', 'CoverImage')->name('CoverImage');
        Route::post('/image', 'ProfileImage')->name('ProfileImage');
        Route::post('/about', 'about')->name('about');
    });
});

Route::get('/network',       fn() => view('network.index'))->name('network');
Route::get('/notifications', fn() => view('notifications.index'))->name('notifications');
Route::get('/messaging',     fn() => view('messaging.index'))->name('messaging');
Route::get('/search',        fn() => view('search.index'))->name('search');

// Placeholder
Route::get('/jobs',     fn() => redirect('/feed'));
Route::get('/premium',  fn() => redirect('/feed'));
Route::get('/settings', fn() => redirect('/feed'));
