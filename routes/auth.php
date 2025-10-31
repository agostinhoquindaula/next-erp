<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Authentication is now handled by Filament.
| All auth routes redirect to Filament admin panel.
|
*/

// Redirect old auth routes to Filament
Route::middleware('guest')->group(function () {
    // Serve the Livewire/Volt auth pages used by the test-suite and app
    Route::get('/register', fn() => view('livewire.pages.auth.register'))->name('register');
    Route::get('/login', fn() => view('livewire.pages.auth.login'))->name('login');
    Route::get('/forgot-password', fn() => view('livewire.pages.auth.forgot-password'))->name('password.request');
    Route::get('/reset-password/{token}', function ($token) {
        return view('livewire.pages.auth.reset-password', ['token' => $token]);
    })->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::get('/verify-email', fn() => view('livewire.pages.auth.verify-email'))->name('verification.notice');
    Route::get('/confirm-password', fn() => view('livewire.pages.auth.confirm-password'))->name('password.confirm');
});

// Signed verification route used by tests (temporary signed URL)
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route as RouteFacade;
use App\Providers\RouteServiceProvider;

RouteFacade::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect(RouteServiceProvider::HOME.'?verified=1');
})->middleware(['auth', 'signed'])->name('verification.verify');

// Keep Filament-based admin auth redirections for other flows
Route::middleware('guest')->group(function () {
    Route::redirect('/admin/login', '/admin/login');
});
