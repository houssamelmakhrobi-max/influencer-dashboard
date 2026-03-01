<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InfluencerController;
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/metrics', [MetricsController::class, 'index'])->name('metrics.index');

// Influencers
Route::get('/influencers', [InfluencerController::class, 'index'])->name('influencers.index');
Route::post('/influencers', [InfluencerController::class, 'store'])->name('influencers.store');
Route::get('/influencers/{influencer}', [InfluencerController::class, 'show'])->name('influencers.show');
Route::put('/influencers/{influencer}', [InfluencerController::class, 'update'])->name('influencers.update');
Route::delete('/influencers/{influencer}', [InfluencerController::class, 'destroy'])->name('influencers.destroy');

// Projects (sub-routes under influencer)
Route::post('/influencers/{influencer}/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

// Videos (sub-routes under project)
Route::post('/projects/{project}/videos', [VideoController::class, 'store'])->name('videos.store');
Route::put('/videos/{video}', [VideoController::class, 'update'])->name('videos.update');
Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');
