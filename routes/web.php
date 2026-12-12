<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}', [PageController::class, 'projectDetails'])->name('project.details');
// Temporarily disabled — restore tomorrow
// Route::get('/media', [PageController::class, 'media'])->name('media');
// Route::get('/careers', [PageController::class, 'careers'])->name('careers');
// Route::get('/contact', [PageController::class, 'contact'])->name('contact');
