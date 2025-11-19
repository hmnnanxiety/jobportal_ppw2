<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index')->middleware('auth');

// Route khusus Admin
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin', function () {
        return "Halaman Admin";
    });
    
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');

    Route::get('/applications/export/{jobId?}', 
    [ApplicationController::class, 'export'])
    ->name('applications.export');
    
    Route::post('/jobs/import', [JobController::class, 'import'])
        ->name('jobs.import');

    Route::put('/applications/{id}/status', [ApplicationController::class, 'updateStatus'])
        ->name('applications.updateStatus');

    Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])
        ->name('jobs.edit');
    Route::put('/jobs/{id}', [JobController::class, 'update'])
        ->name('jobs.update');

    Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/jobs/template', function() {
        $file = public_path('templates/job_import_template.xlsx');

        if (!file_exists($file)) {
            abort(404, 'Template tidak ditemukan');
        }

        return response()->download($file, 'job_import_template.xlsx');
    })->name('jobs.template');
});

// Route Apply Job (User)
Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
    ->name('apply.store')
    ->middleware('auth');

Route::get('/jobs/{id}', [JobController::class, 'show'])
    ->name('jobs.show');

require __DIR__.'/auth.php';