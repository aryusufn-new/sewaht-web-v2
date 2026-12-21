<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/unit/{slug}', [HomeController::class, 'unit'])->name('unit.show');
Route::get('/artikel', [HomeController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{slug}', [HomeController::class, 'article'])->name('articles.show');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');
