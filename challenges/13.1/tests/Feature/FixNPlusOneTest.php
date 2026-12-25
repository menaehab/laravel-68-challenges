<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FixNPlusOneTest extends TestCase
{
    use RefreshDatabase;

    private function seedPosts(int $count): void
    {
        $author = User::factory()->create();
        $commenter = User::factory()->create();

        for ($i = 1; $i <= $count; $i++) {
            $post = Post::create([
                'user_id' => $author->id,
                'title' => "Post {$i}",
                'body' => "Body {$i}",
            ]);

            for ($c = 1; $c <= 5; $c++) {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $commenter->id,
                    'body' => "Approved {$i}-{$c}",
                    'approved' => true,
                ]);
            }

            Comment::create([
                'post_id' => $post->id,
                'user_id' => $commenter->id,
                'body' => "Unapproved {$i}",
                'approved' => false,
            ]);
        }
    }

    public function test_same_query_count_for_2_or_50_posts(): void
    {
        $this->seedPosts(2);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/api/posts')->assertOk();
        $queriesFor2 = count(DB::getQueryLog());

        $this->seedPosts(48);

        DB::flushQueryLog();
        $this->getJson('/api/posts')->assertOk();
        $queriesFor50 = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame($queriesFor2, $queriesFor50, "Expected constant query count, got {$queriesFor2} for 2 posts vs {$queriesFor50} for 50 posts.");
        $this->assertLessThanOrEqual(4, $queriesFor50);
    }

    public function test_returns_only_the_last_3_approved_comments_per_post(): void
    {
        $author = User::factory()->create(['name' => 'Jane Doe']);
        $post = Post::create([
            'user_id' => $author->id,
            'title' => 'First Post',
            'body' => 'Hello world',
        ]);

        $approvedIds = [];
        for ($i = 1; $i <= 5; $i++) {
            $approvedIds[] = Comment::create([
                'post_id' => $post->id,
                'user_id' => $author->id,
                'body' => "Comment {$i}",
                'approved' => true,
            ])->id;
        }

        $response = $this->getJson('/api/posts')->assertOk();
        $comments = $response->json('data.0.comments');

        $this->assertCount(3, $comments);
        $this->assertSame(array_reverse(array_slice($approvedIds, -3)), array_column($comments, 'id'));
        $this->assertSame('Jane Doe', $response->json('data.0.author.name'));
    }

    public function test_unapproved_comments_are_excluded(): void
    {
        $author = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'title' => 'Moderated Post',
            'body' => 'Body',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $author->id,
            'body' => 'Visible comment',
            'approved' => true,
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $author->id,
            'body' => 'Hidden spam',
            'approved' => false,
        ]);

        $response = $this->getJson('/api/posts')->assertOk();
        $comments = $response->json('data.0.comments');

        $this->assertCount(1, $comments);
        $this->assertSame('Visible comment', $comments[0]['body']);
    }

    public function test_prevent_lazy_loading_does_not_throw(): void
    {
        $this->seedPosts(3);

        Model::preventLazyLoading(true);
        try {
            $response = $this->getJson('/api/posts');
            $response->assertOk();
            $this->assertCount(3, $response->json('data'));
        } finally {
            Model::preventLazyLoading(false);
        }
    }
}
