<?php

namespace Tests\Feature;

use App\Models\MealPlan;
use App\Models\MealRenewal;
use App\Models\MealSubscription;
use App\Services\MealBillingGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use ReflectionClass;
use ReflectionMethod;
use RuntimeException;
use Tests\TestCase;

class MealKitSubscriptionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_hidden_tests_build_data_with_learner_factories(): void
    {
        $standard = MealPlan::factory()->standard()->create();
        $family = MealPlan::factory()->family()->create();

        $this->assertSame(3, $standard->meals_per_week);
        $this->assertSame(5, $family->meals_per_week);

        $active = MealSubscription::factory()->active()->create();
        $due = MealSubscription::factory()->due()->create();
        $paused = MealSubscription::factory()->paused()->create();
        $cancelled = MealSubscription::factory()->cancelled()->create();

        $this->assertSame('active', $active->status);
        $this->assertTrue($active->next_delivery_at->isFuture());
        $this->assertSame('active', $due->status);
        $this->assertTrue($due->next_delivery_at->isPast());
        $this->assertSame('paused', $paused->status);
        $this->assertSame('cancelled', $cancelled->status);
    }

    public function test_no_duplicate_renewals_and_report_and_exit_code_are_correct(): void
    {
        MealSubscription::factory()->due()->count(2)->create();
        MealSubscription::factory()->paused()->create();
        MealSubscription::factory()->active()->create();

        $charges = 0;
        $this->app->instance(MealBillingGateway::class, new class($charges) extends MealBillingGateway
        {
            public function __construct(private int &$charges) {}

            public function charge(MealSubscription $subscription): void
            {
                $this->charges++;
            }
        });

        $exitCode = Artisan::call('mealkit:renew', ['--chunk' => 1]);
        $report = json_decode(trim(Artisan::output()), true);

        $this->assertSame(0, $exitCode);
        $this->assertIsArray($report, 'Command must output a JSON report.');
        $this->assertSame(2, $report['processed']);
        $this->assertSame(2, $report['renewed']);
        $this->assertSame(0, $report['failed']);
        $this->assertFalse($report['dry_run']);
        $this->assertSame(2, $charges);
        $this->assertSame(2, MealRenewal::count());

        // Second immediate run produces zero duplicate renewals.
        $secondExit = Artisan::call('mealkit:renew');
        $secondReport = json_decode(trim(Artisan::output()), true);

        $this->assertSame(0, $secondExit);
        $this->assertSame(0, $secondReport['renewed']);
        $this->assertSame(2, $charges);
        $this->assertSame(2, MealRenewal::count());
    }

    public function test_partial_failure_returns_non_zero_exit_code_and_accurate_report(): void
    {
        $sub1 = MealSubscription::factory()->due()->create();
        $sub2 = MealSubscription::factory()->due()->create();

        $failingId = $sub2->id;
        $this->app->instance(MealBillingGateway::class, new class($failingId) extends MealBillingGateway
        {
            public function __construct(private int $failingId) {}

            public function charge(MealSubscription $subscription): void
            {
                if ($subscription->id === $this->failingId) {
                    throw new RuntimeException('Payment failed');
                }
            }
        });

        $exitCode = Artisan::call('mealkit:renew');
        $report = json_decode(trim(Artisan::output()), true);

        $this->assertSame(1, $exitCode);
        $this->assertIsArray($report);
        $this->assertSame(2, $report['processed']);
        $this->assertSame(1, $report['renewed']);
        $this->assertSame(1, $report['failed']);
        $this->assertSame(1, MealRenewal::where('meal_subscription_id', $sub1->id)->count());
        $this->assertSame(0, MealRenewal::where('meal_subscription_id', $sub2->id)->count());
    }

    public function test_readiness_detects_a_backlog_and_live_runs_zero_queries(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/live')->assertOk()->assertJsonPath('status', 'ok');
        $this->assertCount(0, DB::getQueryLog());
        DB::disableQueryLog();

        // No overdue backlog -> healthy 200
        MealSubscription::factory()->active()->create();
        $this->getJson('/ready')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.backlog.status', 'ok');

        // Create an overdue subscription (> 24h past next_delivery_at) -> 503
        MealSubscription::factory()->overdue()->create();

        $this->getJson('/ready')
            ->assertStatus(503)
            ->assertJsonPath('status', 'unhealthy')
            ->assertJsonPath('checks.backlog.status', 'fail');

        // Running renewal clears the backlog -> healthy 200 again
        Artisan::call('mealkit:renew');
        $this->getJson('/ready')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.backlog.status', 'ok');
    }

    public function test_learner_wrote_order_independent_tests(): void
    {
        $this->assertTrue(class_exists(MealKitLearnerTest::class));

        $reflection = new ReflectionClass(MealKitLearnerTest::class);
        $methods = array_filter(
            $reflection->getMethods(ReflectionMethod::IS_PUBLIC),
            fn (ReflectionMethod $m) => str_starts_with($m->getName(), 'test_')
                && $m->getName() !== 'test_todo_write_mealkit_tests'
        );

        $this->assertGreaterThanOrEqual(
            3,
            count($methods),
            'Write at least 3 feature test methods in MealKitLearnerTest.'
        );
    }
}
