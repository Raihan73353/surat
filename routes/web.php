<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratKeluarController;



Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::resource('surats', SuratController::class)->middleware('auth');
Route::get('surats/{surat}/cetak', [SuratController::class, 'cetak'])->name('surats.cetak');
Route::get('surats/{surat}/pdf', [SuratController::class, 'pdf'])->name('surats.pdf');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/buat-admin', [AuthController::class, 'seedAdmin']);

Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('auth');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->middleware('auth');
Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('auth');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('auth');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update')->middleware('auth');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('auth');
Route::get('/user/edit-password', [UserController::class, 'editPassword'])->name('user.editPassword');
Route::put('/user/update-password', [UserController::class, 'updatePassword'])->name('user.updatePassword');


Route::resource('surat-keluars', SuratKeluarController::class);
