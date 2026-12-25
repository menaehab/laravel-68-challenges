<?php

namespace Tests\Feature;

use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SettingsSingletonTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_query_however_many_reads(): void
    {
        DB::table('settings')->insert([
            ['key' => 'max_items', 'value' => '25', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'feature_enabled', 'value' => 'true', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        for ($i = 0; $i < 5; $i++) {
            $service = $this->app->make(SettingsService::class);
            $this->assertSame(25, $service->getInt('max_items', 10));
            $this->assertTrue($service->getBool('feature_enabled', false));
        }

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertCount(1, $queries, 'SettingsService should execute only 1 query per request lifecycle.');
    }

    public function test_missing_key_returns_default(): void
    {
        $service = $this->app->make(SettingsService::class);

        $this->assertSame(42, $service->getInt('nonexistent_int', 42));
        $this->assertTrue($service->getBool('nonexistent_bool', true));
        $this->assertFalse($service->getBool('nonexistent_false', false));
    }

    public function test_overrides_are_not_saved_to_database(): void
    {
        DB::table('settings')->insert([
            'key' => 'max_items',
            'value' => '20',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $service = $this->app->make(SettingsService::class);
        $service->override('max_items', 99);

        $this->assertSame(99, $service->getInt('max_items', 10));
        $this->assertDatabaseHas('settings', ['key' => 'max_items', 'value' => '20']);
    }

    public function test_new_request_does_not_see_previous_request_overrides(): void
    {
        DB::table('settings')->insert([
            ['key' => 'max_items', 'value' => '20', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'feature_enabled', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->getJson('/api/settings/check?override_max=99')
            ->assertOk()
            ->assertJson([
                'max_items' => 99,
                'feature_enabled' => true,
            ]);

        $this->getJson('/api/settings/check')
            ->assertOk()
            ->assertJson([
                'max_items' => 20,
                'feature_enabled' => true,
            ]);
    }
}
