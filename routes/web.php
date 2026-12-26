<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InternshipController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Portal\AnnouncementController;
use App\Http\Controllers\Portal\FacilityController as PortalFacilityController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\InternshipController as PortalInternshipController;
use App\Http\Controllers\Portal\NewsController;
use App\Http\Controllers\Portal\PartnerController as PortalPartnerController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\StudyProgramController as PortalStudyProgramController;
use Illuminate\Support\Facades\Route;

// Halaman publik Portal Politeknik Nusantara
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/program-studi', [PortalStudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PortalStudyProgramController::class, 'show'])->name('study-programs.show')->where('slug', '[a-z0-9-]+');

Route::get('/fasilitas', [PortalFacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [PortalFacilityController::class, 'show'])->name('facilities.show')->where('slug', '[a-z0-9-]+');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show')->where('slug', '[a-z0-9-]+');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show')->where('slug', '[a-z0-9-]+');

Route::get('/mitra', [PortalPartnerController::class, 'index'])->name('partners.index');
Route::get('/mitra/{slug}', [PortalPartnerController::class, 'show'])->name('partners.show')->where('slug', '[a-z0-9-]+');

Route::get('/magang', [PortalInternshipController::class, 'index'])->name('internships.index');
Route::get('/magang/{slug}', [PortalInternshipController::class, 'show'])->name('internships.show')->where('slug', '[a-z0-9-]+');

// Panel Admin Politeknik Nusantara
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:admin-login')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Modul khusus admin
        Route::middleware('role:admin')->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::get('pages', [PageController::class, 'index'])->name('pages.index');
            Route::get('study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
            Route::get('facilities', [FacilityController::class, 'index'])->name('facilities.index');
            Route::get('hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
            Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
            Route::get('site-links', [SiteLinkController::class, 'index'])->name('site-links.index');
        });

        // Modul yang dapat dikelola admin dan editor
        Route::middleware('role:admin,editor')->group(function () {
            Route::get('posts', [PostController::class, 'index'])->name('posts.index');
            Route::get('partners', [PartnerController::class, 'index'])->name('partners.index');
            Route::get('internships', [InternshipController::class, 'index'])->name('internships.index');
        });
    });
});
