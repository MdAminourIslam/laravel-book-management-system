<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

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

// Home Page – show all books
Route::get('/', [BookController::class, 'home']);

// Add Book
Route::get('/add', [BookController::class, 'showAddForm']);
Route::post('/add', [BookController::class, 'addBook']);

// Update Book
Route::get('/update/{id}', [BookController::class, 'showUpdateForm']);
Route::post('/update/{id}', [BookController::class, 'updateBook']);

// Delete Book
Route::get('/delete/{id}', [BookController::class, 'deleteBook']);

// Search Book
Route::get('/search', [BookController::class, 'searchForm']);
Route::post('/search', [BookController::class, 'searchBook']);

