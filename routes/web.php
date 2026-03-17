<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SetLocaleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;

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

Route::get('/', function () {
    return view('welcome');
});
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/student/{student}', [StudentController::class, 'show'])->name('students.show');
Route::get('/create/student', [StudentController::class, 'create'])->name('students.create');
Route::post('/create/student', [StudentController::class, 'store'])->name('students.store');
Route::get('/edit/student/{student}', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/edit/student/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/student/{student}', [StudentController::class, 'destroy'])->name('students.destroy');


Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('auth.store');
Route::get('/logout', [AuthController::class, 'destroy'])->name('logout');
Route::get('/lang/{locale}', [SetLocaleController::class, 'index'])->name('lang');
Route::middleware('auth')->group(function(){
    Route::get('/post', [PostController::class, 'index'])->name('posts.index');
    Route::post('/post', [PostController::class, 'store'])->name('posts.store');
    Route::put('/edit/post/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/edit/post/{post}', [PostController::class, 'edit'])->name('posts.edit');
    Route::get('/document', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/document/add', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/document/add/', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/edit/document/{document}', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/edit/document/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/document/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

});