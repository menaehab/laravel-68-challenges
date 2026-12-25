<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    /**
     * TODO: Fix the N+1 queries, exclude unapproved comments,
     * and return only the last 3 approved comments per post.
     */
    public function index(): JsonResponse
    {
        $posts = Post::all();

        $data = $posts->map(function (Post $post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'author' => [
                    'id' => $post->author->id,
                    'name' => $post->author->name,
                ],
                'comments' => $post->comments->map(fn ($comment) => [
                    'id' => $comment->id,
                    'body' => $comment->body,
                    'created_at' => $comment->created_at?->toISOString(),
                ])->values()->all(),
            ];
        })->values()->all();

        return response()->json(['data' => $data]);
    }
}
