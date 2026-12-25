<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class ResumableExportTest extends TestCase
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

        $this->csvPath = $dir.'/customers_'.uniqid().'.csv';
        $this->checkpointPath = $this->csvPath.'.checkpoint';
    }

    protected function tearDown(): void
    {
        @unlink($this->csvPath);
        @unlink($this->checkpointPath);

        parent::tearDown();
    }

    private function seedCustomers(int $count): void
    {
        $rows = [];
        $now = now();
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = [
                'name' => "Customer {$i}",
                'email' => "customer{$i}@example.com",
                'country' => 'US',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        Customer::insert($rows);
    }

    private function readCsvRows(string $path): array
    {
        $handle = fopen($path, 'r');
        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }

    public function test_each_row_appears_once(): void
    {
        $this->seedCustomers(25);

        $this->artisan('export:customers', [
            'path' => $this->csvPath,
            '--checkpoint' => $this->checkpointPath,
            '--chunk' => 10,
        ])->assertSuccessful();

        $rows = $this->readCsvRows($this->csvPath);
        $this->assertSame(['id', 'name', 'email', 'country'], $rows[0]);
        $this->assertCount(26, $rows);

        $ids = array_map(fn (array $row) => (int) $row[0], array_slice($rows, 1));
        $this->assertSame(Customer::orderBy('id')->pluck('id')->all(), $ids);
    }

    public function test_resumes_correctly_after_mid_run_failure(): void
    {
        $this->seedCustomers(25);

        $selectCount = 0;
        $shouldFail = true;

        DB::listen(function (QueryExecuted $query) use (&$selectCount, &$shouldFail): void {
            if ($shouldFail && str_contains(strtolower($query->sql), 'from "customers"') || ($shouldFail && str_contains(strtolower($query->sql), 'from `customers`'))) {
                $selectCount++;
                if ($selectCount === 2) {
                    throw new RuntimeException('Simulated mid-run database failure');
                }
            }
        });

        try {
            $this->artisan('export:customers', [
                'path' => $this->csvPath,
                '--checkpoint' => $this->checkpointPath,
                '--chunk' => 10,
            ]);
            $this->fail('Expected simulated mid-run failure.');
        } catch (RuntimeException $e) {
            $this->assertSame('Simulated mid-run database failure', $e->getMessage());
        }

        $shouldFail = false;
        $this->assertFileExists($this->checkpointPath);

        $this->artisan('export:customers', [
            'path' => $this->csvPath,
            '--checkpoint' => $this->checkpointPath,
            '--chunk' => 10,
        ])->assertSuccessful();

        $rows = $this->readCsvRows($this->csvPath);
        $this->assertSame(['id', 'name', 'email', 'country'], $rows[0]);
        $this->assertCount(26, $rows);

        $ids = array_map(fn (array $row) => (int) $row[0], array_slice($rows, 1));
        $this->assertSame(Customer::orderBy('id')->pluck('id')->all(), $ids);
        $this->assertSame(count($ids), count(array_unique($ids)));
    }

    public function test_deleting_rows_during_export_skips_no_others(): void
    {
        $this->seedCustomers(20);
        $allIds = Customer::orderBy('id')->pluck('id')->all();

        $deletedAlreadyExported = false;
        $selectCount = 0;

        DB::listen(function (QueryExecuted $query) use (&$selectCount, &$deletedAlreadyExported, $allIds): void {
            $sql = strtolower($query->sql);
            if (! $deletedAlreadyExported && (str_contains($sql, 'from "customers"') || str_contains($sql, 'from `customers`'))) {
                $selectCount++;
                if ($selectCount === 2) {
                    $deletedAlreadyExported = true;
                    // Delete rows from chunk 1 while exporting chunk 2.
                    // OFFSET-based pagination would skip rows 11-15; keyset (id > lastId) will not.
                    DB::table('customers')->whereIn('id', array_slice($allIds, 0, 5))->delete();
                }
            }
        });

        $this->artisan('export:customers', [
            'path' => $this->csvPath,
            '--checkpoint' => $this->checkpointPath,
            '--chunk' => 5,
        ])->assertSuccessful();

        $rows = $this->readCsvRows($this->csvPath);
        $exportedIds = array_map(fn (array $row) => (int) $row[0], array_slice($rows, 1));

        $this->assertSame($allIds, $exportedIds);
    }

    public function test_memory_stays_flat_with_chunked_queries(): void
    {
        $this->seedCustomers(150);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $memBefore = memory_get_usage(true);

        $this->artisan('export:customers', [
            'path' => $this->csvPath,
            '--checkpoint' => $this->checkpointPath,
            '--chunk' => 25,
        ])->assertSuccessful();

        $memDelta = memory_get_usage(true) - $memBefore;
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $customerSelects = array_filter($queries, function (array $q): bool {
            $sql = strtolower($q['query']);

            return str_starts_with($sql, 'select') && str_contains($sql, 'customers');
        });

        $this->assertGreaterThanOrEqual(6, count($customerSelects), 'Export must read customers in multiple chunks.');
        foreach ($customerSelects as $q) {
            $this->assertStringNotContainsString('offset', strtolower($q['query']), 'Must use primary-key chunking, not OFFSET.');
        }
        $this->assertLessThan(10 * 1024 * 1024, $memDelta);
    }
}
