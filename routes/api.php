<?php

use App\Http\Controllers\AuthorBookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Book CRUD
Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::delete('/books/{id}',[BookController::class, 'destroy']);
Route::put('/books/{id}',[BookController::class, 'update']);

//Relation
Route::get('authors/{id}/books', [AuthorBookController::class, 'index']);
Route::post('authors/{id}/books', [AuthorBookController::class, 'store']);

// Author CRUD
Route::get('/authors', [AuthorController::class, 'index']);

// Category CRUD
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);

Route::post('/books/{id}/categories/attach', [BookCategoryController::class, 'attach']);
