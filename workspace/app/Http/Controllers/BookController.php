<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        // TODO: Return all books sorted by title ascending.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function show(Book $book): JsonResponse
    {
        // TODO: Return the bound book.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function store(Request $request): JsonResponse
    {
        // TODO: Validate (title, author, price), create the book, and return 201.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
