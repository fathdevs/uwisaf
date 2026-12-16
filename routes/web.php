<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/program', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/program/{campaign:slug}', [CampaignController::class, 'show'])->name('campaigns.show');

Route::get('/donasi/{campaign:slug}', [DonationController::class, 'create'])->name('donations.create');
Route::post('/donasi/{campaign:slug}', [DonationController::class, 'store'])->name('donations.store');
Route::get('/donasi/{reference}/bayar', [DonationController::class, 'pay'])->name('donations.pay');
Route::post('/donasi/{reference}/selesaikan', [DonationController::class, 'settle'])->name('donations.settle');
Route::get('/donasi/{reference}/status', [DonationController::class, 'show'])->name('donations.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{post:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/tentang', [PageController::class, 'about'])->name('about');
