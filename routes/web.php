<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/project/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/projects', [PortfolioController::class, 'all'])->name('portfolio.all');