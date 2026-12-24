<?php

use App\Http\Controllers\AdminAboutController;
use App\Http\Controllers\AdminAceeInclusiveController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBrandLogoController;
use App\Http\Controllers\AdminCareerController;
use App\Http\Controllers\AdminFileManagerController;
use App\Http\Controllers\AdminHeroSlideController;
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\AdminMediaController;
use App\Http\Controllers\AdminNriController;
use App\Http\Controllers\AdminPageHeaderController;
use App\Http\Controllers\AdminPolicyController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdminTeamController;
use App\Http\Controllers\AdminTestimonialController;
use App\Http\Controllers\AdminTrackingController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}', [PageController::class, 'projectDetails'])->name('project.details');
Route::get('/media', [PageController::class, 'media'])->name('media');
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::post('/careers/apply', [PageController::class, 'applyCareer'])->name('careers.apply');
Route::get('/nri-corner', [PageController::class, 'nri'])->name('nri');
Route::get('/acee-inclusive', [PageController::class, 'aceeInclusive'])->name('acee.inclusive');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/policy/{slug}', [PageController::class, 'policy'])->name('policy.show');

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.login'));
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/profile', [AdminAuthController::class, 'profile'])->name('admin.profile');
    Route::put('/profile', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/password', [AdminAuthController::class, 'updatePassword'])->name('admin.password.update');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/media', [AdminMediaController::class, 'index'])->name('admin.media.index');
    Route::get('/media/create', [AdminMediaController::class, 'create'])->name('admin.media.create');
    Route::post('/media', [AdminMediaController::class, 'store'])->name('admin.media.store');
    Route::get('/media/{clipping}/edit', [AdminMediaController::class, 'edit'])->name('admin.media.edit');
    Route::put('/media/{clipping}', [AdminMediaController::class, 'update'])->name('admin.media.update');
    Route::delete('/media/{clipping}', [AdminMediaController::class, 'destroy'])->name('admin.media.destroy');

    Route::get('/careers', [AdminCareerController::class, 'index'])->name('admin.careers.index');
    Route::post('/careers', [AdminCareerController::class, 'store'])->name('admin.careers.store');
    Route::put('/careers/{career}', [AdminCareerController::class, 'update'])->name('admin.careers.update');
    Route::delete('/careers/{career}', [AdminCareerController::class, 'destroy'])->name('admin.careers.destroy');

    Route::get('/applications', [AdminCareerController::class, 'applications'])->name('admin.applications.index');
    Route::put('/applications/{application}/status', [AdminCareerController::class, 'updateApplicationStatus'])->name('admin.applications.status');
    Route::delete('/applications/{application}', [AdminCareerController::class, 'destroyApplication'])->name('admin.applications.destroy');

    Route::get('/page-headers', [AdminPageHeaderController::class, 'index'])->name('admin.headers.index');
    Route::put('/page-headers/{pageKey}', [AdminPageHeaderController::class, 'update'])->name('admin.headers.update');

    Route::get('/hero-slides', [AdminHeroSlideController::class, 'index'])->name('admin.hero.index');
    Route::post('/hero-slides', [AdminHeroSlideController::class, 'store'])->name('admin.hero.store');
    Route::put('/hero-slides/{slide}', [AdminHeroSlideController::class, 'update'])->name('admin.hero.update');
    Route::delete('/hero-slides/{slide}', [AdminHeroSlideController::class, 'destroy'])->name('admin.hero.destroy');

    Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('admin.testimonials.index');
    Route::post('/testimonials', [AdminTestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::put('/testimonials/{testimonial}', [AdminTestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');

    Route::get('/brands', [AdminBrandLogoController::class, 'index'])->name('admin.brands.index');
    Route::post('/brands', [AdminBrandLogoController::class, 'store'])->name('admin.brands.store');
    Route::put('/brands/{brand}', [AdminBrandLogoController::class, 'update'])->name('admin.brands.update');
    Route::delete('/brands/{brand}', [AdminBrandLogoController::class, 'destroy'])->name('admin.brands.destroy');

    Route::get('/projects', [AdminProjectController::class, 'index'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('admin.projects.create');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('admin.projects.destroy');

    Route::get('/tracking', [AdminTrackingController::class, 'index'])->name('admin.tracking.index');
    Route::put('/tracking', [AdminTrackingController::class, 'update'])->name('admin.tracking.update');

    Route::get('/team', [AdminTeamController::class, 'index'])->name('admin.team.index');
    Route::put('/team/director', [AdminTeamController::class, 'updateDirector'])->name('admin.team.director.update');
    Route::get('/team/create', [AdminTeamController::class, 'create'])->name('admin.team.create');
    Route::post('/team', [AdminTeamController::class, 'store'])->name('admin.team.store');
    Route::get('/team/{member}/edit', [AdminTeamController::class, 'edit'])->name('admin.team.edit');
    Route::put('/team/{member}', [AdminTeamController::class, 'update'])->name('admin.team.update');
    Route::delete('/team/{member}', [AdminTeamController::class, 'destroy'])->name('admin.team.destroy');

    Route::get('/policies', [AdminPolicyController::class, 'index'])->name('admin.policies.index');
    Route::get('/policies/create', [AdminPolicyController::class, 'create'])->name('admin.policies.create');
    Route::post('/policies', [AdminPolicyController::class, 'store'])->name('admin.policies.store');
    Route::get('/policies/{policy}/edit', [AdminPolicyController::class, 'edit'])->name('admin.policies.edit');
    Route::put('/policies/{policy}', [AdminPolicyController::class, 'update'])->name('admin.policies.update');
    Route::delete('/policies/{policy}', [AdminPolicyController::class, 'destroy'])->name('admin.policies.destroy');

    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');

    Route::get('/about', [AdminAboutController::class, 'index'])->name('admin.about.index');
    Route::put('/about', [AdminAboutController::class, 'update'])->name('admin.about.update');

    Route::get('/nri', [AdminNriController::class, 'index'])->name('admin.nri.index');
    Route::put('/nri', [AdminNriController::class, 'update'])->name('admin.nri.update');

    Route::get('/home-sections', [AdminHomeController::class, 'index'])->name('admin.home.index');
    Route::put('/home-sections', [AdminHomeController::class, 'update'])->name('admin.home.update');

    Route::get('/acee-inclusive', [AdminAceeInclusiveController::class, 'index'])->name('admin.acee.index');
    Route::put('/acee-inclusive', [AdminAceeInclusiveController::class, 'update'])->name('admin.acee.update');

    Route::get('/files', [AdminFileManagerController::class, 'index'])->name('admin.files.index');
    Route::get('/files/list', [AdminFileManagerController::class, 'list'])->name('admin.files.list');
    Route::post('/files/upload', [AdminFileManagerController::class, 'upload'])->name('admin.files.upload');
    Route::post('/files/upload-multiple', [AdminFileManagerController::class, 'uploadMultiple'])->name('admin.files.upload.multiple');
    Route::post('/files/crop', [AdminFileManagerController::class, 'crop'])->name('admin.files.crop');
    Route::delete('/files', [AdminFileManagerController::class, 'destroy'])->name('admin.files.destroy');
});
