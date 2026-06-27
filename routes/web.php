<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;

// --- ระบบใบเสร็จ ---
Route::get('/receipts/create', [ReceiptController::class, 'create']);
Route::post('/receipts/store', [ReceiptController::class, 'store']);
Route::get('/receipts', [ReceiptController::class, 'index']);
Route::get('/receipts/{id}', [ReceiptController::class, 'show']);

// --- ระบบลูกค้า ---
Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/create', [CustomerController::class, 'create']);
Route::post('/customers', [CustomerController::class, 'store']);
Route::get('/customers/{id}/edit', [CustomerController::class, 'edit']);
Route::put('/customers/{id}', [CustomerController::class, 'update']);
Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);

// --- ระบบบริการ ---
Route::get('/services', [ServiceController::class, 'index']);