<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactAdminController;
use Illuminate\Support\Facades\Cache;

// Route Publik (Slide 29, 63, 93)
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('projects.show');

// Route Post (Pertemuan 8 - Slide 11, 15)
Route::get('/post', [PostController::class, 'index'])->name('post.index');

// Route Wajib Login / Post Group (Slide 29, 43, 61, 62, 70)
Route::prefix('post')->name('post.')->middleware('auth')->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('skills', SkillController::class)->only(['edit', 'update']);

    // Gallery Project (Slide 50, 61, 62 & Pertemuan 10 Report)
    Route::post('/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
    Route::put('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'updateCaption'])->name('projects.gallery.caption');
    Route::delete('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.gallery.destroy');

    Route::get('/contacts', [ContactAdminController::class, 'index'])
    ->name('contacts.index');

    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
    ->name('contacts.show');
});

// Route Middleware Custom Admin (Slide 32)
Route::get('/admin', function () {
    return 'Halo Admin! Kamu berhasil mengakses halaman ini.';
})->middleware(['auth', 'admin']);

// Route Breeze Profile & Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/dashboard/clear-cache', function () {
    Cache::forget('home_experiences');
    Cache::forget('home_educations');

    return redirect()->route('dashboard')
        ->with('success', 'Cache Experiences dan Educations berhasil dihapus.');
})->middleware(['auth', 'verified'])->name('dashboard.clear-cache');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

require __DIR__.'/auth.php';
