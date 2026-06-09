<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Auth routes
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('projects', ProjectController::class);
    Route::get('/projects-export/csv', [ProjectController::class, 'exportCsv'])->name('projects.export.csv');
    Route::get('/projects-export/pdf', [ProjectController::class, 'exportPdf'])->name('projects.export.pdf');

    Route::resource('workers', WorkerController::class);
    Route::get('/workers-export/csv', [WorkerController::class, 'exportCsv'])->name('workers.export.csv');
    Route::get('/workers-export/pdf', [WorkerController::class, 'exportPdf'])->name('workers.export.pdf');

    Route::resource('materials', MaterialController::class);
    Route::get('/materials-export/csv', [MaterialController::class, 'exportCsv'])->name('materials.export.csv');
    Route::get('/materials-export/pdf', [MaterialController::class, 'exportPdf'])->name('materials.export.pdf');

    Route::resource('assignments', AssignmentController::class);
    Route::get('/assignments-export/csv', [AssignmentController::class, 'exportCsv'])->name('assignments.export.csv');
    Route::get('/assignments-export/pdf', [AssignmentController::class, 'exportPdf'])->name('assignments.export.pdf');
});
