<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Parent\ParentController;
use App\Http\Controllers\Hospital\HospitalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('hospitals', \App\Http\Controllers\Admin\HospitalManagementController::class);
    Route::resource('vaccines', \App\Http\Controllers\Admin\VaccineController::class);
    Route::get('children', [\App\Http\Controllers\Admin\ChildController::class, 'index'])->name('children.index');
    Route::get('requests', [\App\Http\Controllers\Admin\RequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{id}/approve', [\App\Http\Controllers\Admin\RequestController::class, 'approve'])->name('requests.approve');
    Route::get('requests/{id}/reject', [\App\Http\Controllers\Admin\RequestController::class, 'reject'])->name('requests.reject');
    Route::get('bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'downloadPdf'])->name('reports.pdf');
});

// Parent Routes
Route::middleware(['auth', 'parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
    Route::resource('children', \App\Http\Controllers\Parent\ChildController::class);
    Route::get('schedule', [\App\Http\Controllers\Parent\ScheduleController::class, 'index'])->name('schedule.index');
    Route::get('bookings', [\App\Http\Controllers\Parent\BookingController::class, 'index'])->name('bookings.index');
    Route::get('book', [\App\Http\Controllers\Parent\BookingController::class, 'create'])->name('bookings.create');
    Route::post('book', [\App\Http\Controllers\Parent\BookingController::class, 'store'])->name('bookings.store');
    Route::get('requests', [\App\Http\Controllers\Parent\RequestController::class, 'index'])->name('requests.index');
    Route::get('requests/create', [\App\Http\Controllers\Parent\RequestController::class, 'create'])->name('requests.create');
    Route::post('requests', [\App\Http\Controllers\Parent\RequestController::class, 'store'])->name('requests.store');
    Route::get('reports', [\App\Http\Controllers\Parent\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [\App\Http\Controllers\Parent\ReportController::class, 'downloadPdf'])->name('reports.pdf');
    Route::get('profile', [\App\Http\Controllers\Parent\ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile', [\App\Http\Controllers\Parent\ProfileController::class, 'update'])->name('profile.update');
});

// Hospital Routes
Route::middleware(['auth', 'hospital'])->prefix('hospital')->name('hospital.')->group(function () {
    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');
    Route::get('bookings', [\App\Http\Controllers\Hospital\BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{id}/status/{status}', [\App\Http\Controllers\Hospital\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('vaccination', [\App\Http\Controllers\Hospital\BookingController::class, 'vaccination'])->name('vaccination.index');
    Route::get('profile', [\App\Http\Controllers\Hospital\ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile', [\App\Http\Controllers\Hospital\ProfileController::class, 'update'])->name('profile.update');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';