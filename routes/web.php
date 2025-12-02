<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/legends', [LegendController::class, 'index'])->name('legends.index');

Route::middleware('auth')->group(function () {
    Route::get('/legends/create', [LegendController::class, 'create'])->name('legends.create');
    Route::post('/legends', [LegendController::class, 'store'])->name('legends.store');
    Route::get('/legends/{legend}/edit', [LegendController::class, 'edit'])->name('legends.edit');
    Route::put('/legends/{legend}', [LegendController::class, 'update'])->name('legends.update');
    Route::delete('/legends/{legend}', [LegendController::class, 'destroy'])->name('legends.destroy');

    Route::get('/my-legends', [LegendController::class, 'myLegends'])->name('legends.my');
});

Route::get('/legends/{legend}', [LegendController::class, 'show'])->name('legends.show');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/legends', [AdminController::class, 'legends'])->name('admin.legends');
    Route::post('/legends/{legend}/approve', [AdminController::class, 'approveLegend'])->name('admin.legends.approve');
    Route::post('/legends/{legend}/reject', [AdminController::class, 'rejectLegend'])->name('admin.legends.reject');

    Route::resource('categories', CategoryController::class)->names('admin.categories');
});
