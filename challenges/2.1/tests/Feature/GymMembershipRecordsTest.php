<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Plan;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GymMembershipRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrate_and_rollback_both_succeed(): void
    {
        $this->assertTrue(Schema::hasTable('plans'), 'Table "plans" does not exist.');
        $this->assertTrue(Schema::hasTable('members'), 'Table "members" does not exist.');

        $this->artisan('migrate:rollback', ['--step' => 1])->assertExitCode(0);

        $this->assertFalse(Schema::hasTable('members'), 'Table "members" was not dropped on rollback.');
        $this->assertFalse(Schema::hasTable('plans'), 'Table "plans" was not dropped on rollback.');

        $this->artisan('migrate')->assertExitCode(0);

        $this->assertTrue(Schema::hasTable('plans'));
        $this->assertTrue(Schema::hasTable('members'));
    }

    public function test_default_status_is_active_and_plan_relationship_works(): void
    {
        $plan = Plan::create([
            'name' => 'Gold',
            'monthly_price' => 49.99,
        ]);

        $member = Member::create([
            'plan_id' => $plan->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);

        $fresh = $member->fresh();
        $this->assertSame('active', $fresh->status);
        $this->assertNotNull($fresh->plan);
        $this->assertSame($plan->id, $fresh->plan->id);
        $this->assertSame('Gold', $fresh->plan->name);
    }

    public function test_duplicate_email_throws_query_exception(): void
    {
        $plan = Plan::create(['name' => 'Basic', 'monthly_price' => 19.99]);

        Member::create([
            'plan_id' => $plan->id,
            'name' => 'User One',
            'email' => 'dup@example.com',
        ]);

        $this->expectException(QueryException::class);

        Member::create([
            'plan_id' => $plan->id,
            'name' => 'User Two',
            'email' => 'dup@example.com',
        ]);
    }

    public function test_unknown_plan_id_is_rejected(): void
    {
        $this->expectException(QueryException::class);

        Member::create([
            'plan_id' => 999999,
            'name' => 'Ghost Member',
            'email' => 'ghost@example.com',
        ]);
    }
}
