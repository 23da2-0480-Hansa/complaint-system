<?php

use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Student Routes
Route::get('/student/login', [StudentAuthController::class, 'showLogin']);
Route::post('/student/login', [StudentAuthController::class, 'login']);
Route::get('/student/register', [StudentAuthController::class, 'showRegister']);
Route::post('/student/register', [StudentAuthController::class, 'register']);
Route::post('/student/logout', [StudentAuthController::class, 'logout']);
Route::get('/student/dashboard', [StudentDashboardController::class, 'index']);
Route::post('/student/complaint/store', [StudentDashboardController::class, 'store']);

// NEW ROUTES FOR EDIT, UPDATE, DELETE
Route::get('/student/complaint/edit/{id}', [StudentDashboardController::class, 'edit'])->name('complaint.edit');
Route::post('/student/complaint/update/{id}', [StudentDashboardController::class, 'update'])->name('complaint.update');
Route::delete('/student/complaint/delete/{id}', [StudentDashboardController::class, 'destroy'])->name('complaint.delete');

// Admin Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
Route::post('/admin/update-status', [AdminDashboardController::class, 'updateStatus']);
Route::delete('/admin/delete-complaint/{id}', [AdminDashboardController::class, 'delete'])->name('admin.complaint.delete');