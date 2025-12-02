<?php

use App\Http\Controllers\EmployeeAuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Employee Authentication Routes
Route::get('/', [EmployeeAuthController::class, 'showLoginForm'])->name('employee.login');
Route::post('/', [EmployeeAuthController::class, 'login'])->name('employee.login.post');
Route::post('/logout', [EmployeeAuthController::class, 'logout'])->name('employee.logout');

Route::get('/dashboard', function () {
    return Inertia::render('employee/Dashboard', [
        'employee' => session()->only(['employee_id', 'employee_name', 'employee_email'])
    ]);
})->name('employee.dashboard');

// Admin routes
Route::get('/welcome', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('/admin/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
