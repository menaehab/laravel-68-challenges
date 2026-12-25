<?php

namespace Tests\Feature;

use App\Models\ChannelBooking;
use App\Models\Room;
use App\Models\SyncCheckpoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelChannelManagerTest extends TestCase
{
    use RefreshDatabase;

    private string $secret = 'chsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Http::preventStrayRequests();
        config()->set('channel_manager.base_url', 'https://channel.example.test/api');
        config()->set('channel_manager.webhook_secret', $this->secret);
        Carbon::setTestNow(Carbon::parse('2026-05-01 10:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function postSignedBooking(array $payload): \Illuminate\Testing\TestResponse
    {
        $rawBody = json_encode($payload);
        $timestamp = now()->timestamp;
        $signature = hash_hmac('sha256', $timestamp.'.'.$rawBody, $this->secret);

        return $this->call('POST', '/api/webhooks/channel/bookings', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_SIGNATURE' => $signature,
        ], $rawBody);
    }

    public function test_repeated_booking_is_stored_once(): void
    {
        $room = Room::create(['partner_id' => 'rm-101', 'name' => 'Deluxe King', 'total_units' => 10]);

        $payload = [
            'event_id' => 'bk_evt_001',
            'room_partner_id' => 'rm-101',
            'guest_name' => 'Ada Lovelace',
            'units' => 2,
            'check_in' => '2026-06-01',
            'check_out' => '2026-06-04',
        ];

        $this->postSignedBooking($payload)->assertStatus(202);
        $this->postSignedBooking($payload)->assertStatus(200);

        $this->assertSame(1, ChannelBooking::where('event_id', 'bk_evt_001')->count());
        $this->assertSame($room->id, ChannelBooking::first()->room_id);
    }

    public function test_availability_updates_after_a_booking(): void
    {
        $room = Room::create(['partner_id' => 'rm-202', 'name' => 'Ocean Suite', 'total_units' => 8]);

        Http::fake([
            'https://channel.example.test/api/rooms/rm-202/availability' => Http::sequence()
                ->push(['available_units' => 6], 200)
                ->push(['available_units' => 4], 200),
        ]);

        $this->getJson("/api/rooms/{$room->id}/availability")
            ->assertOk()
            ->assertJsonPath('available_units', 6)
            ->assertJsonPath('degraded', false);

        $this->postSignedBooking([
            'event_id' => 'bk_evt_002',
            'room_partner_id' => 'rm-202',
            'guest_name' => 'Grace Hopper',
            'units' => 2,
            'check_in' => '2026-06-10',
            'check_out' => '2026-06-12',
        ])->assertStatus(202);

        $this->getJson("/api/rooms/{$room->id}/availability")
            ->assertOk()
            ->assertJsonPath('available_units', 4);
    }

    public function test_partner_outage_returns_stale_data(): void
    {
        $room = Room::create(['partner_id' => 'rm-303', 'name' => 'Garden Room', 'total_units' => 5]);

        Http::fake([
            'https://channel.example.test/api/rooms/rm-303/availability' => Http::sequence()
                ->push(['available_units' => 3], 200)
                ->push(['error' => 'Outage'], 503),
        ]);

        $this->getJson("/api/rooms/{$room->id}/availability")
            ->assertOk()
            ->assertJsonPath('available_units', 3)
            ->assertJsonPath('degraded', false);

        Carbon::setTestNow(now()->addMinutes(10));

        $this->getJson("/api/rooms/{$room->id}/availability")
            ->assertOk()
            ->assertJsonPath('available_units', 3)
            ->assertJsonPath('degraded', true);
    }

    public function test_import_resumes_after_failure(): void
    {
        $page2Attempts = 0;

        Http::fake(function (Request $request) use (&$page2Attempts) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            $cursor = $query['cursor'] ?? null;

            if ($cursor === null) {
                return Http::response([
                    'data' => [['partner_id' => 'rm-1', 'name' => 'Standard', 'total_units' => 10]],
                    'next_cursor' => 'pg2',
                ]);
            }

            if ($cursor === 'pg2') {
                $page2Attempts++;
                if ($page2Attempts === 1) {
                    return Http::response(['error' => 'Temporary outage'], 500);
                }

                return Http::response([
                    'data' => [['partner_id' => 'rm-2', 'name' => 'Penthouse', 'total_units' => 2]],
                    'next_cursor' => null,
                ]);
            }

            return Http::response(['error' => 'Unknown cursor'], 404);
        });

        $this->artisan('channel:sync-rooms')->assertExitCode(1);
        $this->assertSame(1, Room::count());
        $this->assertSame('pg2', SyncCheckpoint::where('name', 'rooms')->value('cursor'));

        $this->artisan('channel:sync-rooms')->assertExitCode(0);
        $this->assertSame(2, Room::count());
        Http::assertSentCount(3);
    }
}
