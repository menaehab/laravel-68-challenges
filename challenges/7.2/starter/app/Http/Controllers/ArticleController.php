<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        // TODO: Return published articles.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function show(Article $article): JsonResponse
    {
        // TODO: Return the published article.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function adminIndex(): JsonResponse
    {
        // TODO: Return all articles using withoutGlobalScope(PublishedScope::class).
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
