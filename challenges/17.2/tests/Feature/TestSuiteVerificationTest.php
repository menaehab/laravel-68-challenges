<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class TestSuiteVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_plan_factory_and_states_work(): void
    {
        $monthly = Plan::factory()->monthly()->create();
        $yearly = Plan::factory()->yearly()->create();

        $this->assertSame('monthly', $monthly->interval);
        $this->assertSame('yearly', $yearly->interval);
        $this->assertNotSame($monthly->slug, $yearly->slug);
        $this->assertGreaterThan(0, $monthly->price_cents);
    }

    public function test_subscription_factory_states_and_relationships_work(): void
    {
        $active = Subscription::factory()->active()->create();
        $trialing = Subscription::factory()->trialing()->create();
        $pastDue = Subscription::factory()->pastDue()->create();
        $cancelled = Subscription::factory()->cancelled()->create();

        $this->assertSame('active', $active->status);
        $this->assertSame('trialing', $trialing->status);
        $this->assertNotNull($trialing->trial_ends_at);
        $this->assertSame('past_due', $pastDue->status);
        $this->assertSame('cancelled', $cancelled->status);
        $this->assertNotNull($cancelled->cancelled_at);

        $this->assertInstanceOf(User::class, $active->user);
        $this->assertInstanceOf(Plan::class, $active->plan);
    }

    public function test_learner_wrote_subscription_system_tests(): void
    {
        $this->assertTrue(
            class_exists(SubscriptionSystemTest::class),
            'Expected learner test class Tests\Feature\SubscriptionSystemTest to exist.'
        );

        $reflection = new ReflectionClass(SubscriptionSystemTest::class);
        $testMethods = array_filter(
            $reflection->getMethods(ReflectionMethod::IS_PUBLIC),
            fn (ReflectionMethod $m) => str_starts_with($m->getName(), 'test_')
                && $m->getName() !== 'test_todo_write_subscription_feature_tests'
        );

        $this->assertGreaterThanOrEqual(
            4,
            count($testMethods),
            'Write at least 4 feature test methods in SubscriptionSystemTest covering subscribe, duplicate guard, cancel, and authorization.'
        );
    }
}
