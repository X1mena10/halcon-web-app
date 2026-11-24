<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserManagementController;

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
});

// Gestión de usuarios y roles exclusiva de Administrator
Route::middleware(['auth', 'role:Administrator'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::post('/', [UserManagementController::class, 'store'])->name('store');
    Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
    Route::patch('/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('toggle');
});