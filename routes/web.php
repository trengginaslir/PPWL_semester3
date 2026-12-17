
<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// Halaman utama portfolio
Route::get('/', [PortfolioController::class, 'home'])->name('home');

// Halaman publik: about (experiences dan educations)
Route::get('/about', [PortfolioController::class, 'about'])->name('about');

// Halaman publik: daftar project dan detail project
Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('projects');

Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])
    ->name('projects.show');

// Form contact (POST dibatasi 3 pesan per menit per IP)
Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Dashboard bawaan Laravel
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Pengaturan profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Halaman admin portfolio
Route::prefix('post')->name('post.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Bersihkan cache portfolio
    Route::post('cache/clear', [DashboardController::class, 'clearCache'])
        ->middleware('admin')
        ->name('cache.clear');

    // Profile admin
    Route::get('profile-saya', function () {
        return 'Halo, ' . auth()->user()->name;
    })->name('profile-saya');

    // Project
    Route::resource('projects', ProjectController::class)->except('destroy');

    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])
        ->middleware('admin')
        ->name('projects.destroy');

    // Upload gambar gallery
    Route::post('projects/{project}/images', [ProjectGalleryController::class, 'store'])
        ->name('projects.images.store');

    // Edit caption gallery
    Route::put(
        'projects/{project}/images/{image}',
        [ProjectGalleryController::class, 'update']
    )->name('projects.images.update');

    Route::resource('skills', SkillController::class)
        ->only(['index', 'store', 'edit', 'update']);

    Route::delete('skills/{skill}', [SkillController::class, 'destroy'])
        ->middleware('admin')
        ->name('skills.destroy');
    
    // Experiences
    Route::resource('experiences', ExperienceController::class)
        ->only(['index', 'store', 'update']);

    Route::delete('experiences/{experience}', [ExperienceController::class, 'destroy'])
        ->middleware('admin')
        ->name('experiences.destroy');

    // Educations
    Route::resource('educations', EducationController::class)
        ->only(['index', 'store', 'update'])
        ->parameters(['educations' => 'education']);

    Route::delete('educations/{education}', [EducationController::class, 'destroy'])
        ->middleware('admin')
        ->name('educations.destroy');

    // Pesan masuk dari form contact
    Route::resource('contacts', ContactAdminController::class)
        ->only(['index', 'show']);

    Route::delete(
        'projects/{project}/images/{image}',
        [ProjectGalleryController::class, 'destroy']
    )->middleware('admin')->name('projects.images.destroy');
});

require __DIR__.'/auth.php';
