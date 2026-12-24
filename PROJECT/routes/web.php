<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Middleware\SetPortfolioLocale;
use Illuminate\Support\Facades\Route;

Route::middleware(SetPortfolioLocale::class)->group(function () {
    $pages = function () {
        Route::get('/', [PortfolioController::class, 'home'])->name('home');
        Route::get('/karya/{slug}', [PortfolioController::class, 'karya'])->name('karya.show');
        Route::get('/blog', [PortfolioController::class, 'blog'])->name('blog');
        Route::get('/blog/{slug}', [PortfolioController::class, 'artikel'])->name('artikel.show');
    };

    $pages();
    Route::prefix('en')->name('en.')->group($pages);
});
