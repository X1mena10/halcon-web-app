<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\OrderManagementController;

Route::get('/', function () {
    return view('welcome');
});

// Login y Logout solo para empleados de Halcón (sin registro público de clientes)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Bloquear acceso público a /register
Route::any('/register', function () {
    abort(403, 'El registro público de cuentas está deshabilitado. Solo los empleados pueden acceder.');
});

// Dashboard protegido para empleados activos con rol asignado
Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/dashboard', [UserManagementController::class, 'dashboard'])->name('dashboard');
    Route::get('/home', [UserManagementController::class, 'dashboard'])->name('home');

    // Gestión de pedidos (Order Management)
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderManagementController::class, 'index'])->name('index');
        Route::get('/create', [OrderManagementController::class, 'create'])->name('create');
        Route::post('/', [OrderManagementController::class, 'store'])->name('store');
        Route::get('/trashed', [OrderManagementController::class, 'trashed'])->name('trashed');
        Route::put('/trashed/{id}', [OrderManagementController::class, 'updateTrashed'])->name('trashed.update');
        Route::post('/trashed/{id}/restore', [OrderManagementController::class, 'restore'])->name('trashed.restore');
        Route::get('/{order}', [OrderManagementController::class, 'show'])->name('show');
        Route::get('/{order}/edit', [OrderManagementController::class, 'edit'])->name('edit');
        Route::put('/{order}', [OrderManagementController::class, 'update'])->name('update');
        Route::delete('/{order}', [OrderManagementController::class, 'destroy'])->name('destroy');
    });
});

// Gestión de usuarios y roles exclusiva de Administrator
Route::middleware(['auth', 'role:Administrator'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::post('/', [UserManagementController::class, 'store'])->name('store');
    Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
    Route::patch('/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('toggle');
});