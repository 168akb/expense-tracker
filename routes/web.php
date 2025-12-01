<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\HomeController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/welcome', [HomeController::class, 'index']);

//Category Route
Route::get('/category', [CategoryController::class, 'index']);
Route::get('/category/data', [CategoryController::class, 'getData'])->name('category.data');
Route::get('/category/{id}/show', [CategoryController::class, 'show'])->name('category.show');
Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
Route::post('/category/{id}/update', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

//Record Route
Route::get('/record', [RecordController::class, 'index']);
Route::get('/record/filter', [RecordController::class, 'filter'])->name('record.filter');
Route::post('/record/store', [RecordController::class, 'store'])->name('record.store');
Route::get('/record/{id}/show', [RecordController::class, 'show'])->name('record.show');
Route::post('/record/{id}/update', [RecordController::class, 'update'])->name('record.update');
Route::delete('/record/{id}', [RecordController::class, 'destroy'])->name('record.destroy');


