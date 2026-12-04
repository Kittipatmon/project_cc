<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EStockController;
use App\Http\Controllers\MediaRequestController;
use App\Http\Controllers\BusinessCardController;
use App\Http\Controllers\ChecklistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home / Landing Page (Matches the attached modern FinTech/Crypto reference design)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index', [HomeController::class, 'index'])->name('index');

// Authentication (appkum_user employees)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 1. Kumwell eStock System
Route::get('/estock', [EStockController::class, 'index'])->name('estock');
Route::get('/estock/budget/report', [EStockController::class, 'budgetReport'])->name('estock.budget.report');
Route::get('/estock/report/export', [EStockController::class, 'exportReport'])->name('estock.report.export');
Route::get('/estock/requests/{estockRequest}/form', [EStockController::class, 'showRequestForm'])->name('estock.request.form');
Route::prefix('/estock/api')->group(function () {
    Route::get('/state', [EStockController::class, 'state']);
    Route::post('/items', [EStockController::class, 'storeItem']);
    Route::put('/items/{item}', [EStockController::class, 'updateItem']);
    Route::delete('/items/{item}', [EStockController::class, 'destroyItem']);
    Route::post('/items/{item}/adjust', [EStockController::class, 'adjustStock']);
    Route::post('/categories', [EStockController::class, 'storeCategory']);
    Route::put('/categories/{category}', [EStockController::class, 'updateCategory']);
    Route::delete('/categories/{category}', [EStockController::class, 'destroyCategory']);
    Route::post('/requests', [EStockController::class, 'storeRequest']);
    Route::post('/requests/{estockRequest}/sign', [EStockController::class, 'signStep']);
    Route::post('/requests/{estockRequest}/return', [EStockController::class, 'signReturn']);
    Route::post('/requests/{estockRequest}/approve', [EStockController::class, 'approveRequest']);
    Route::post('/rbac/assignments', [EStockController::class, 'storeRoleAssignment']);
    Route::delete('/rbac/assignments/{assignment}', [EStockController::class, 'destroyRoleAssignment']);
    Route::put('/rbac/roles/{role}', [EStockController::class, 'updateRolePermissions']);
});

// 2. Kumwell CC Media Request System
Route::get('/media', [MediaRequestController::class, 'index'])->name('media');
Route::get('/media-request', [MediaRequestController::class, 'index'])->name('media.alias');
Route::get('/media/requests/{mediaRequest}/form', [MediaRequestController::class, 'showRequestForm'])->name('media.request.form');
Route::get('/media/report/export', [MediaRequestController::class, 'exportReport'])->name('media.report.export');
Route::prefix('/media/api')->group(function () {
    Route::get('/state', [MediaRequestController::class, 'state']);
    Route::post('/requests', [MediaRequestController::class, 'storeRequest']);
    Route::post('/requests/{mediaRequest}/approve', [MediaRequestController::class, 'approveStep']);
    Route::post('/requests/{mediaRequest}/review', [MediaRequestController::class, 'reviewRequest']);
    Route::post('/requests/{mediaRequest}/comment', [MediaRequestController::class, 'addComment']);
    Route::post('/requests/{mediaRequest}/confirm', [MediaRequestController::class, 'confirmComplete']);
    Route::post('/services', [MediaRequestController::class, 'storeService']);
    Route::put('/services/{service}', [MediaRequestController::class, 'updateService']);
    Route::delete('/services/{service}', [MediaRequestController::class, 'destroyService']);
});

// 3. e-Business Card System
Route::get('/ecard', [BusinessCardController::class, 'index'])->name('ecard');
Route::get('/business-card', [BusinessCardController::class, 'index'])->name('ecard.alias');

// Requirement Checklist & Q&A
Route::get('/checklist', [ChecklistController::class, 'index'])->name('checklist');

// Original Welcome (for reference)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
