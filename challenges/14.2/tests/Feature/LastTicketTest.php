<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Grammars\SQLiteGrammar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class LastTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_20_requests_for_5_tickets_give_exactly_5_successes_and_stock_never_goes_negative(): void
    {
        $event = Event::create(['name' => 'Laracon Finale', 'stock' => 5]);
        $users = User::factory()->count(20)->create();

        $successes = 0;
        $conflicts = 0;

        foreach ($users as $user) {
            $response = $this->postJson("/api/events/{$event->id}/bookings", [
                'user_id' => $user->id,
                'quantity' => 1,
            ]);

            if ($response->status() === 201) {
                $successes++;
            } elseif (in_array($response->status(), [409, 422], true)) {
                $conflicts++;
            }
        }

        $this->assertSame(5, $successes);
        $this->assertSame(15, $conflicts);
        $this->assertSame(5, Booking::where('event_id', $event->id)->count());
        $this->assertSame(0, $event->fresh()->stock);
    }

    public function test_query_contains_for_update(): void
    {
        $event = Event::create(['name' => 'Locked Concert', 'stock' => 3]);
        $user = User::factory()->create();

        $connection = DB::connection();
        $originalGrammar = $connection->getQueryGrammar();

        if ($connection->getDriverName() === 'sqlite') {
            $connection->setQueryGrammar(new class($connection) extends SQLiteGrammar
            {
                protected function compileLock(Builder $query, $value): string
                {
                    if ($value === true) {
                        return '/* for update */';
                    }

                    return parent::compileLock($query, $value);
                }
            });
        }

        try {
            DB::flushQueryLog();
            DB::enableQueryLog();

            $this->postJson("/api/events/{$event->id}/bookings", [
                'user_id' => $user->id,
                'quantity' => 1,
            ])->assertCreated();

            $queries = DB::getQueryLog();
            DB::disableQueryLog();
        } finally {
            $connection->setQueryGrammar($originalGrammar);
        }

        $hasForUpdate = false;
        foreach ($queries as $q) {
            if (str_contains(strtolower($q['query']), 'for update')) {
                $hasForUpdate = true;
                break;
            }
        }

        $this->assertTrue($hasForUpdate, 'Expected a SELECT ... FOR UPDATE query via lockForUpdate().');
    }

    public function test_failure_creates_no_booking_and_restores_stock(): void
    {
        $event = Event::create(['name' => 'Rollback Show', 'stock' => 5]);
        $user = User::factory()->create();

        Booking::creating(function (): void {
            throw new RuntimeException('Simulated booking write failure');
        });

        try {
            $response = $this->postJson("/api/events/{$event->id}/bookings", [
                'user_id' => $user->id,
                'quantity' => 2,
            ]);
            $this->assertGreaterThanOrEqual(500, $response->status());
        } finally {
            Booking::flushEventListeners();
        }

        $this->assertSame(5, $event->fresh()->stock);
        $this->assertSame(0, Booking::count());
    }
}
