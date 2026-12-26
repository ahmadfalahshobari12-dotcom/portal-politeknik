<?php

use App\Http\Controllers\Portal\AnnouncementController;
use App\Http\Controllers\Portal\FacilityController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\InternshipController;
use App\Http\Controllers\Portal\NewsController;
use App\Http\Controllers\Portal\PartnerController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\StudyProgramController;
use Illuminate\Support\Facades\Route;

// Halaman publik Portal Politeknik Nusantara
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show')->where('slug', '[a-z0-9-]+');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('facilities.show')->where('slug', '[a-z0-9-]+');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show')->where('slug', '[a-z0-9-]+');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show')->where('slug', '[a-z0-9-]+');

Route::get('/mitra', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/mitra/{slug}', [PartnerController::class, 'show'])->name('partners.show')->where('slug', '[a-z0-9-]+');

Route::get('/magang', [InternshipController::class, 'index'])->name('internships.index');
Route::get('/magang/{slug}', [InternshipController::class, 'show'])->name('internships.show')->where('slug', '[a-z0-9-]+');
