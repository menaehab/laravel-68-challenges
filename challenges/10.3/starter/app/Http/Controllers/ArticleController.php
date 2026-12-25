<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        // TODO:
        // 1. Run ONE aggregate query on articles (count, max(updated_at), max(id)) to compute an ETag.
        // 2. Read max-age from config('etag.max_age', 60) and set Cache-Control.
        // 3. If If-None-Match matches the ETag, return 304 Not Modified with empty body without loading articles.
        // 4. Otherwise load articles and return 200 JSON { data: [...] } with ETag and Cache-Control.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
