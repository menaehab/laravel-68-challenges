<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\Episode;
use App\Models\Show;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class PodcastNetworkTest extends TestCase
{
    use RefreshDatabase;

    private string $csvPath;

    private string $checkpointPath;

    protected function setUp(): void
    {
        parent::setUp();

        $dir = storage_path('framework/testing/exports');
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $this->csvPath = $dir.'/downloads_'.uniqid().'.csv';
        $this->checkpointPath = $this->csvPath.'.checkpoint';
    }

    protected function tearDown(): void
    {
        @unlink($this->csvPath);
        @unlink($this->checkpointPath);

        parent::tearDown();
    }

    private function seedNetwork(int $showCount, int $episodesPerShow = 2, int $downloadsPerEpisode = 3): void
    {
        for ($s = 1; $s <= $showCount; $s++) {
            $show = Show::create([
                'title' => "Show {$s}",
                'slug' => "show-{$s}-".uniqid(),
                'host_name' => "Host {$s}",
            ]);

            for ($e = 1; $e <= $episodesPerShow; $e++) {
                $episode = Episode::create([
                    'show_id' => $show->id,
                    'title' => "Episode {$s}-{$e}",
                    'published_at' => Carbon::parse('2026-01-01 00:00:00')->addDays($s + $e),
                    'duration_seconds' => 1800,
                ]);

                for ($d = 1; $d <= $downloadsPerEpisode; $d++) {
                    Download::create([
                        'episode_id' => $episode->id,
                        'country' => 'US',
                        'downloaded_at' => now(),
                    ]);
                }
            }
        }
    }

    public function test_each_endpoint_respects_query_budget(): void
    {
        $this->seedNetwork(2, 2, 2);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/api/network/dashboard')->assertOk();
        $dashboardSmall = count(DB::getQueryLog());

        DB::flushQueryLog();
        $this->getJson('/api/shows?sort=downloads_count&direction=desc')->assertOk();
        $showsSmall = count(DB::getQueryLog());

        $this->seedNetwork(10, 2, 2);

        DB::flushQueryLog();
        $this->getJson('/api/network/dashboard')->assertOk();
        $dashboardLarge = count(DB::getQueryLog());

        DB::flushQueryLog();
        $this->getJson('/api/shows?sort=downloads_count&direction=desc')->assertOk();
        $showsLarge = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame($dashboardSmall, $dashboardLarge);
        $this->assertLessThanOrEqual(4, $dashboardLarge);

        $this->assertSame($showsSmall, $showsLarge);
        $this->assertLessThanOrEqual(3, $showsLarge);
    }

    public function test_dashboard_and_listing_figures_match(): void
    {
        $showA = Show::create(['title' => 'Alpha', 'slug' => 'alpha', 'host_name' => 'Alice']);
        $showB = Show::create(['title' => 'Beta', 'slug' => 'beta', 'host_name' => 'Bob']);

        $epA1 = Episode::create(['show_id' => $showA->id, 'title' => 'A1', 'published_at' => '2026-01-02 10:00:00', 'duration_seconds' => 600]);
        $epA2 = Episode::create(['show_id' => $showA->id, 'title' => 'A2', 'published_at' => '2026-01-05 10:00:00', 'duration_seconds' => 900]);
        $epB1 = Episode::create(['show_id' => $showB->id, 'title' => 'B1', 'published_at' => '2026-01-03 10:00:00', 'duration_seconds' => 700]);

        for ($i = 0; $i < 4; $i++) {
            Download::create(['episode_id' => $epA1->id, 'country' => 'US', 'downloaded_at' => now()]);
        }
        Download::create(['episode_id' => $epA2->id, 'country' => 'GB', 'downloaded_at' => now()]);
        Download::create(['episode_id' => $epB1->id, 'country' => 'DE', 'downloaded_at' => now()]);

        $dashboard = $this->getJson('/api/network/dashboard')->assertOk();
        $this->assertSame(2, $dashboard->json('shows_count'));
        $this->assertSame(3, $dashboard->json('episodes_count'));
        $this->assertSame(6, $dashboard->json('downloads_count'));
        $this->assertSame('Alpha', $dashboard->json('top_shows.0.title'));
        $this->assertSame(5, $dashboard->json('top_shows.0.downloads_count'));

        $listing = $this->getJson('/api/shows?sort=downloads_count&direction=desc')->assertOk();
        $this->assertSame('Alpha', $listing->json('data.0.title'));
        $this->assertSame(2, $listing->json('data.0.episodes_count'));
        $this->assertSame(5, $listing->json('data.0.downloads_count'));
        $this->assertStringContainsString('2026-01-05', (string) $listing->json('data.0.latest_episode_at'));
    }

    public function test_export_resumes_without_duplicates(): void
    {
        $this->seedNetwork(2, 2, 5); // 20 downloads

        $selectCount = 0;
        $shouldFail = true;

        DB::listen(function (QueryExecuted $query) use (&$selectCount, &$shouldFail): void {
            $sql = strtolower($query->sql);
            if ($shouldFail && (str_contains($sql, 'from "downloads"') || str_contains($sql, 'from `downloads`'))) {
                $selectCount++;
                if ($selectCount === 2) {
                    throw new RuntimeException('Simulated export crash');
                }
            }
        });

        try {
            $this->artisan('export:downloads', [
                'path' => $this->csvPath,
                '--checkpoint' => $this->checkpointPath,
                '--chunk' => 8,
            ]);
            $this->fail('Expected simulated export crash.');
        } catch (RuntimeException $e) {
            $this->assertSame('Simulated export crash', $e->getMessage());
        }

        $shouldFail = false;

        $this->artisan('export:downloads', [
            'path' => $this->csvPath,
            '--checkpoint' => $this->checkpointPath,
            '--chunk' => 8,
        ])->assertSuccessful();

        $handle = fopen($this->csvPath, 'r');
        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        $this->assertSame(['id', 'episode_id', 'country', 'downloaded_at'], $rows[0]);
        $ids = array_map(fn (array $r) => (int) $r[0], array_slice($rows, 1));
        $this->assertSame(Download::orderBy('id')->pluck('id')->all(), $ids);
        $this->assertSame(count($ids), count(array_unique($ids)));
    }

    public function test_disallowed_sort_gives_422(): void
    {
        $this->seedNetwork(1, 1, 1);

        $this->getJson('/api/shows?sort=host_name')->assertStatus(422);
        $this->getJson('/api/shows?sort=title&direction=sideways')->assertStatus(422);
    }
}
