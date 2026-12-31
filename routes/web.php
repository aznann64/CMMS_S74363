<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmmsController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/role', [CmmsController::class, 'switchRole'])->name('cmms.role');
    Route::get('/', [CmmsController::class, 'index'])->name('cmms.index');
    Route::post('/work-orders', [CmmsController::class, 'createWorkOrder'])->name('cmms.wo.create');
    Route::post('/work-orders/{id}/transition', [CmmsController::class, 'transitionWorkOrder'])->name('cmms.wo.transition');
    Route::post('/spares/issue', [CmmsController::class, 'issueSpare'])->name('cmms.spare.issue');
});
