<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\VerifyJwtToken;

Route::get('/', [App\Http\Controllers\LoginController::class , 'index'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class , 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\LoginController::class , 'logout'])->name('logout');

Route::middleware(['auth', VerifyJwtToken::class])->group(function () {
    Route::get('/admin/dashboard', function () {
            return view('dashboards.admin.admin-dashboard');
        }
        )->name('admin-dashboard');

        Route::get('/admin/users', [App\Http\Controllers\Admin\Users\AdminUserController::class , 'index'])->name('admin.users.index');
        Route::post('/admin/users', [App\Http\Controllers\Admin\Users\AdminUserController::class , 'store'])->name('admin.users.store');
        Route::get('/admin/users/{id}/edit', [App\Http\Controllers\Admin\Users\AdminUserController::class , 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{id}', [App\Http\Controllers\Admin\Users\AdminUserController::class , 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{id}', [App\Http\Controllers\Admin\Users\AdminUserController::class , 'destroy'])->name('admin.users.destroy');

        Route::get('/hr/dashboard', function () {
            return view('dashboards.hr.hr-dashboard');
        }
        )->name('hr-dashboard');

        Route::get('/employees/dashboard', function () {
            return view('dashboards.employees.employees-dashboard');
        }
        )->name('employees-dashboard');

        Route::get('/dashboard', function () { // Fallback/Test dashboard
            return view('dashboard');
        }
        );
    });
