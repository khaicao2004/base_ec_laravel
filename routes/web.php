<?php

use App\Http\Controllers\ProfileController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Locale-prefixed Routes
|--------------------------------------------------------------------------
| All routes are prefixed with /{locale} (vi, ja, en)
| Example: /vi/dashboard, /ja/profile
*/

// Redirect root to default locale
Route::get('/', function () {
    return redirect('/' . SetLocale::DEFAULT_LOCALE);
});

// All localized routes
Route::prefix('{locale}')
    ->where(['locale' => 'vi|ja|en'])
    ->middleware(SetLocale::class)
    ->group(function () {
        
        // Public routes
        Route::get('/', function () {
            return view('welcome');
        })->name('home');

        // Auth required routes
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');

        Route::middleware('auth')->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        // Include auth routes (login, register, etc.)
        require __DIR__.'/auth.php';
    });
