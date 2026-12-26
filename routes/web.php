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

        // Modul khusus admin (editor ditolak 403 oleh middleware role + Policy)
        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show'])->parameters(['users' => 'id']);
            Route::resource('pages', PageController::class)->except(['show'])->parameters(['pages' => 'id']);
            Route::resource('study-programs', StudyProgramController::class)->except(['show'])->parameters(['study-programs' => 'id']);
            Route::resource('facilities', FacilityController::class)->except(['show'])->parameters(['facilities' => 'id']);
            Route::resource('hero-slides', HeroSlideController::class)->except(['show'])->parameters(['hero-slides' => 'id']);
            Route::resource('testimonials', TestimonialController::class)->except(['show'])->parameters(['testimonials' => 'id']);
            Route::resource('site-links', SiteLinkController::class)->except(['show'])->parameters(['site-links' => 'id']);
        });

        // Modul yang dapat dikelola admin dan editor
        Route::middleware('role:admin,editor')->group(function () {
            Route::resource('posts', PostController::class)->except(['show'])->parameters(['posts' => 'id']);
            Route::resource('partners', PartnerController::class)->except(['show'])->parameters(['partners' => 'id']);
            Route::resource('internships', InternshipController::class)->except(['show'])->parameters(['internships' => 'id']);
        });
    });
});
