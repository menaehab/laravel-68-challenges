<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Book::orderBy('title')->get());
    }

    public function show(Book $book): JsonResponse
    {
        // TODO: Return the bound book.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function byIsbn(string $isbn): JsonResponse
    {
        // TODO: Find the book by ISBN (or 404) and return it.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
