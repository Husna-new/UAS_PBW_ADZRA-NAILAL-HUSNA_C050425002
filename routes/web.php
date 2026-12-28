<?php

use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\InternshipController;
use App\Http\Controllers\Portal\NewsController;
use App\Http\Controllers\Portal\PageController;
use App\Http\Controllers\Portal\PartnerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PageController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/internships', [InternshipController::class, 'index'])->name('internships.index');
Route::get('/internships/{slug}', [InternshipController::class, 'show'])->name('internships.show');
