<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\SearchBooksController;
use Illuminate\Support\Facades\Route;

// TODO: Register GET /books/search using SearchBooksController without colliding with /books/{book}.

Route::get('/books/{book}', [BookController::class, 'show']);
