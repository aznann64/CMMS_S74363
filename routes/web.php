<?php

use App\Http\Controllers\CmmsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CmmsController::class, 'index'])->name('cmms.index');
Route::post('/role', [CmmsController::class, 'switchRole'])->name('cmms.role');
Route::post('/work-orders', [CmmsController::class, 'createWorkOrder'])->name('cmms.wo.create');
Route::post('/work-orders/{id}/transition', [CmmsController::class, 'transitionWorkOrder'])->name('cmms.wo.transition');
Route::post('/spares/issue', [CmmsController::class, 'issueSpare'])->name('cmms.spare.issue');
