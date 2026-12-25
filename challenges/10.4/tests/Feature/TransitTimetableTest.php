<?php

namespace Tests\Feature;

use App\Models\Trip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class TransitTimetableTest extends TestCase
{
    use RefreshDatabase;

    public function test_429_carries_correlation_id(): void
    {
        Trip::factory()->count(2)->create(['station_code' => 'CENTRAL']);

        for ($i = 0; $i < 5; $i++) {
            $this->getJson('/api/stations/CENTRAL/timetable')->assertOk();
        }

        $this->withHeader('X-Correlation-Id', 'cid-429-check')
            ->getJson('/api/stations/CENTRAL/timetable')
            ->assertStatus(429)
            ->assertHeader('X-Correlation-Id', 'cid-429-check');
    }

    public function test_304_carries_correlation_id(): void
    {
        Trip::factory()->count(2)->create(['station_code' => 'NORTH']);

        $etag = $this->getJson('/api/stations/NORTH/timetable')
            ->assertOk()
            ->headers->get('ETag');

        $this->assertNotEmpty($etag);

        $this->withHeaders([
            'If-None-Match' => $etag,
            'X-Correlation-Id' => 'cid-304-check',
        ])
            ->getJson('/api/stations/NORTH/timetable')
            ->assertStatus(304)
            ->assertHeader('X-Correlation-Id', 'cid-304-check');
    }

    public function test_every_request_has_exactly_one_log_entry(): void
    {
        Log::spy();
        Trip::factory()->create(['station_code' => 'EAST']);

        $first = $this->withHeader('X-Correlation-Id', 'cid-1')
            ->getJson('/api/stations/EAST/timetable')
            ->assertOk();

        $etag = $first->headers->get('ETag');

        $this->withHeaders([
            'If-None-Match' => $etag,
            'X-Correlation-Id' => 'cid-2',
        ])
            ->getJson('/api/stations/EAST/timetable')
            ->assertStatus(304);

        for ($i = 0; $i < 3; $i++) {
            $this->getJson('/api/stations/EAST/timetable')->assertOk();
        }

        $this->withHeader('X-Correlation-Id', 'cid-6')
            ->getJson('/api/stations/EAST/timetable')
            ->assertStatus(429);

        Log::shouldHaveReceived('info')->times(6);
    }

    public function test_limit_resets_after_window(): void
    {
        Trip::factory()->create(['station_code' => 'WEST']);

        for ($i = 0; $i < 5; $i++) {
            $this->getJson('/api/stations/WEST/timetable')->assertOk();
        }

        $this->getJson('/api/stations/WEST/timetable')->assertStatus(429);

        $this->travel(61)->seconds();

        $this->getJson('/api/stations/WEST/timetable')->assertOk();
    }

    public function test_304_does_not_load_the_trips(): void
    {
        Trip::factory()->count(4)->create(['station_code' => 'SOUTH']);

        $etag = $this->getJson('/api/stations/SOUTH/timetable')
            ->assertOk()
            ->headers->get('ETag');

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->withHeader('If-None-Match', $etag)
            ->getJson('/api/stations/SOUTH/timetable')
            ->assertStatus(304);

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertSame('', $response->getContent());
        $this->assertCount(1, $queries, 'Expected 304 to execute only 1 aggregate query without loading trips.');
    }
}
