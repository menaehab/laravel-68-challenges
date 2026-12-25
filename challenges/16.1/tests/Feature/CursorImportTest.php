<?php

namespace Tests\Feature;

use App\Models\ImportCheckpoint;
use App\Models\PartnerItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CursorImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config()->set('partner.base_url', 'https://partner.example.test/api');
    }

    public function test_all_pages_are_read(): void
    {
        Http::fake([
            'https://partner.example.test/api/items' => Http::response([
                'data' => [
                    ['partner_id' => 'p-1', 'name' => 'Item 1', 'price' => 100],
                    ['partner_id' => 'p-2', 'name' => 'Item 2', 'price' => 200],
                ],
                'next_cursor' => 'c2',
            ]),
            'https://partner.example.test/api/items?cursor=c2' => Http::response([
                'data' => [
                    ['partner_id' => 'p-3', 'name' => 'Item 3', 'price' => 300],
                ],
                'next_cursor' => null,
            ]),
        ]);

        $this->artisan('import:partner-items')->assertExitCode(0);

        $this->assertSame(3, PartnerItem::count());
        $this->assertDatabaseHas('partner_items', ['partner_id' => 'p-3', 'name' => 'Item 3', 'price' => 300]);
    }

    public function test_running_twice_creates_no_duplicates(): void
    {
        Http::fake([
            'https://partner.example.test/api/items' => Http::response([
                'data' => [
                    ['partner_id' => 'p-1', 'name' => 'Widget v1', 'price' => 500],
                ],
                'next_cursor' => null,
            ]),
        ]);

        $this->artisan('import:partner-items')->assertExitCode(0);

        Http::fake([
            'https://partner.example.test/api/items' => Http::response([
                'data' => [
                    ['partner_id' => 'p-1', 'name' => 'Widget v2', 'price' => 750],
                ],
                'next_cursor' => null,
            ]),
        ]);

        $this->artisan('import:partner-items')->assertExitCode(0);

        $this->assertSame(1, PartnerItem::count());
        $this->assertDatabaseHas('partner_items', ['partner_id' => 'p-1', 'name' => 'Widget v2', 'price' => 750]);
    }

    public function test_after_500_it_resumes_from_last_checkpoint(): void
    {
        $page2Calls = 0;

        Http::fake(function (Request $request) use (&$page2Calls) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            $cursor = $query['cursor'] ?? null;

            if ($cursor === null) {
                return Http::response([
                    'data' => [['partner_id' => 'p-1', 'name' => 'Page 1', 'price' => 100]],
                    'next_cursor' => 'c2',
                ]);
            }

            if ($cursor === 'c2') {
                $page2Calls++;
                if ($page2Calls === 1) {
                    return Http::response(['error' => 'Temporary error'], 500);
                }

                return Http::response([
                    'data' => [['partner_id' => 'p-2', 'name' => 'Page 2', 'price' => 200]],
                    'next_cursor' => null,
                ]);
            }

            return Http::response(['error' => 'Unexpected cursor'], 404);
        });

        $this->artisan('import:partner-items')->assertExitCode(1);
        $this->assertSame(1, PartnerItem::count());
        $this->assertSame('c2', ImportCheckpoint::where('name', 'partner_items')->value('cursor'));

        // Re-run should resume from c2 without re-fetching page 1.
        $this->artisan('import:partner-items')->assertExitCode(0);
        $this->assertSame(2, PartnerItem::count());

        Http::assertSentCount(3);
    }

    public function test_stops_at_max_pages_with_clear_exit_code(): void
    {
        Http::fake([
            'https://partner.example.test/api/items' => Http::response([
                'data' => [['partner_id' => 'p-1', 'name' => 'One', 'price' => 100]],
                'next_cursor' => 'c2',
            ]),
            'https://partner.example.test/api/items?cursor=c2' => Http::response([
                'data' => [['partner_id' => 'p-2', 'name' => 'Two', 'price' => 200]],
                'next_cursor' => null,
            ]),
        ]);

        $this->artisan('import:partner-items', ['--max-pages' => 1])->assertExitCode(2);
        $this->assertSame(1, PartnerItem::count());
        $this->assertSame('c2', ImportCheckpoint::where('name', 'partner_items')->value('cursor'));

        $this->artisan('import:partner-items', ['--max-pages' => 1])->assertExitCode(0);
        $this->assertSame(2, PartnerItem::count());
    }
}
