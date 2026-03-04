<?php

use App\Http\Controllers\Auth\SocialAuthController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    dd(Auth::user());
    return "Success";
});

Route::get('/login', function () {
    return "Not yet Logged in";
})->name('login');

Route::get('/logout', function () {
   Auth::logout();
   return redirect('/dashboard');
})->name('login');



Route::get('auth/{provider}', [SocialAuthController::class, 'redirectToProvider'])
    ->name('social.redirect');

Route::get('auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])
    ->name('social.callback');
