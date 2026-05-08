<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\UserController;

Route::get('/user/tambah', [UserController::class, 'tambah']);
Route::post('/user/tambah_simpan', [UserController::class, 'tambah_simpan']);
Route::get('/user/ubah/{id}', [UserController::class, 'ubah']);
Route::put('/user/ubah_simpan/{id}', [UserController::class, 'ubah_simpan']);
Route::get('/user/hapus/{id}', [UserController::class, 'hapus']);
Route::get('/user/attr', [UserController::class, 'attributeChanges']);
Route::get('/user/first-or-create', [UserController::class, 'firstOrCreateExample']);
Route::get('/user/first-or-new', [UserController::class, 'firstOrNewExample']);
Route::get('/user/agg', [UserController::class, 'aggregate']);
Route::get('/user/{id}', [UserController::class, 'show']);
Route::get('/user/tambah', [UserController::class, 'tambah']);
Route::post('/user/tambah_simpan', [UserController::class, 'tambah_simpan']);
Route::get('/user/ubah/{id}', [UserController::class, 'ubah']);
Route::put('/user/ubah_simpan/{id}', [UserController::class, 'ubah_simpan']);
Route::get('/user/hapus/{id}', [UserController::class, 'hapus']);
Route::get('/user/aggregate', [UserController::class, 'testAggregate']);
Route::get('/user', [UserController::class, 'index']);
Route::get('/level', [LevelController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});
Route::get('/greeting', function () {
    return view('hello', ['name' => 'Andi']);
});
