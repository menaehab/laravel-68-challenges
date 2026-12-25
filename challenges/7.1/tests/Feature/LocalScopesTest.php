<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LocalScopesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_each_scope_works_alone(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        $past = Event::create(['title' => 'Past', 'city' => 'Cairo', 'price' => 50, 'is_free' => false, 'starts_at' => now()->subDay()]);
        $futureCairo = Event::create(['title' => 'Future Cairo', 'city' => 'Cairo', 'price' => 200, 'is_free' => false, 'starts_at' => now()->addDay()]);
        $futureAlex = Event::create(['title' => 'Future Alex', 'city' => 'Alexandria', 'price' => 80, 'is_free' => false, 'starts_at' => now()->addDays(2)]);

        $this->assertEqualsCanonicalizing(
            [$futureCairo->id, $futureAlex->id],
            Event::upcoming()->pluck('id')->all()
        );

        $this->assertEqualsCanonicalizing(
            [$past->id, $futureCairo->id],
            Event::inCity('Cairo')->pluck('id')->all()
        );

        $this->assertEqualsCanonicalizing(
            [$past->id, $futureAlex->id],
            Event::cheaperThan(100)->pluck('id')->all()
        );
    }

    public function test_any_chaining_order_gives_same_result(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        $match = Event::create(['title' => 'Match', 'city' => 'Cairo', 'price' => 80, 'is_free' => false, 'starts_at' => now()->addDay()]);
        Event::create(['title' => 'Expensive', 'city' => 'Cairo', 'price' => 300, 'is_free' => false, 'starts_at' => now()->addDay()]);
        Event::create(['title' => 'Past Cheap', 'city' => 'Cairo', 'price' => 20, 'is_free' => false, 'starts_at' => now()->subHour()]);
        Event::create(['title' => 'Other City', 'city' => 'Giza', 'price' => 20, 'is_free' => false, 'starts_at' => now()->addDay()]);

        $order1 = Event::upcoming()->inCity('Cairo')->cheaperThan(100)->pluck('id')->all();
        $order2 = Event::cheaperThan(100)->upcoming()->inCity('Cairo')->pluck('id')->all();
        $order3 = Event::inCity('Cairo')->cheaperThan(100)->upcoming()->pluck('id')->all();

        $this->assertSame([$match->id], $order1);
        $this->assertSame($order1, $order2);
        $this->assertSame($order1, $order3);
    }

    public function test_event_starting_now_is_included_in_upcoming(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        $startingNow = Event::create([
            'title' => 'Right Now',
            'city' => 'Cairo',
            'price' => 50,
            'is_free' => false,
            'starts_at' => now(),
        ]);

        $oneSecondAgo = Event::create([
            'title' => 'Just Passed',
            'city' => 'Cairo',
            'price' => 50,
            'is_free' => false,
            'starts_at' => now()->subSecond(),
        ]);

        $ids = Event::upcoming()->pluck('id')->all();

        $this->assertContains($startingNow->id, $ids);
        $this->assertNotContains($oneSecondAgo->id, $ids);
    }

    public function test_or_where_inside_cheaper_than_does_not_break_chained_conditions(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        $freeInCairo = Event::create(['title' => 'Free Cairo', 'city' => 'Cairo', 'price' => 500, 'is_free' => true, 'starts_at' => now()->addDay()]);
        $freeInAlex = Event::create(['title' => 'Free Alex', 'city' => 'Alexandria', 'price' => 500, 'is_free' => true, 'starts_at' => now()->addDay()]);

        $ids = Event::inCity('Cairo')->cheaperThan(100)->pluck('id')->all();

        $this->assertSame([$freeInCairo->id], $ids);
        $this->assertNotContains($freeInAlex->id, $ids);
    }
}
