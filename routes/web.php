<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalaryController;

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

Route::get('/', function () {
    return view('welcome');
});

//salary routes
Route::get('/salary', [SalaryController::class, 'index'])->name('salary.index');
Route::get('/salary/create', [SalaryController::class, 'create'])->name('salary.create');
Route::post('/salary', [SalaryController::class, 'store'])->name('salary.store');
Route::get('/salary/{id}/edit', [SalaryController::class, 'edit'])->name('salary.edit');
Route::put('/salary/{id}', [SalaryController::class, 'update'])->name('salary.update');
Route::delete('/salary/{id}', [SalaryController::class, 'destroy'])->name('salary.destroy');