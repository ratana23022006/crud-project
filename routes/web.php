<?php

use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[LibraryController::class,'index']);
Route::post('/insert',[LibraryController::class,'insert']);
Route::post('/update/{id}',[LibraryController::class,'update']);
Route::post('/delete/{id}',[LibraryController::class,'delete']);
