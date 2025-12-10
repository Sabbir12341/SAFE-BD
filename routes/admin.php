<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AdminAuthController;


// Admin routes - only accessible to authenticated users
Route::middleware('auth')->group(function () {
    
    // Dashboard (Admin home page)
    Route::get('/admin', function () {
        return view('admin.dashboard'); // You can create this view
    })->name('admin.dashboard');

    // Project routes
    Route::prefix('admin/projects')->name('admin.projects.')->group(function () {
        // Index route for listing all projects
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        
        // Create route to display form for adding a new project
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        
        // Store route to save new project
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        
        // Show route to view a single project
        Route::get('{project}', [ProjectController::class, 'show'])->name('show');
        
        // Edit route to display form for editing an existing project
        Route::get('{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        
        // Update route to save edited project
        Route::put('{project}', [ProjectController::class, 'update'])->name('update');
        
        // Destroy route to delete a project
        Route::delete('{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

    // Gallery routes
    Route::prefix('admin/galleries')->name('admin.galleries.')->group(function () {
        // Index route for listing all galleries
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        
        // Create route to display form for adding a new gallery
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        
        // Store route to save new gallery
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        
        // Show route to view a single gallery
        Route::get('{gallery}', [GalleryController::class, 'show'])->name('show');
        
        // Edit route to display form for editing an existing gallery
        Route::get('{gallery}/edit', [GalleryController::class, 'edit'])->name('edit');
        
        // Update route to save edited gallery
        Route::put('{gallery}', [GalleryController::class, 'update'])->name('update');
        
        // Destroy route to delete a gallery
        Route::delete('{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
    });

    // Additional routes can go here for more admin functionality
    // For example, a route for user management or settings

});

// Admin authentication routes (optional) - you can use Laravel’s built-in auth system
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
