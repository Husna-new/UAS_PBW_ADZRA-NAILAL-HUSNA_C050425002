<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\InternshipController as AdminInternshipController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

        // Setiap resource memakai {record} agar base AdminCrudController
        // dapat menyelesaikan model secara konsisten melalui Eloquent.
        $resources = [
            'posts' => AdminPostController::class,
            'users' => AdminUserController::class,
            'partners' => AdminPartnerController::class,
            'internships' => AdminInternshipController::class,
            'hero-slides' => AdminHeroSlideController::class,
            'pages' => AdminPageController::class,
            'study-programs' => AdminStudyProgramController::class,
            'facilities' => AdminFacilityController::class,
            'testimonials' => AdminTestimonialController::class,
            'site-links' => AdminSiteLinkController::class,
        ];

        foreach ($resources as $uri => $controller) {
            Route::resource($uri, $controller)->parameters([$uri => 'record']);
        }
    });
