<?php

use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sales');

// sales
Route::get('/sales/trash', [SaleController::class, 'trash'])->name('sales.trash');
Route::post('/sales/{id}/restore', [SaleController::class, 'restore'])->name('sales.restore');
Route::delete('/sales/{id}/force-delete', [SaleController::class, 'forceDelete'])->name('sales.forceDelete');
Route::resource('sales', SaleController::class);

// users
Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
