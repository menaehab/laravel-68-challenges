<?php

namespace Tests\Feature;

use App\Models\RenewalInvoice;
use App\Models\Subscription;
use App\Models\User;
use App\Services\BillingGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Tests\TestCase;

class BatchCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    private function createDueSubscription(?User $user = null, int $amount = 1900): Subscription
    {
        return Subscription::create([
            'user_id' => ($user ?? User::factory()->create())->id,
            'plan_name' => 'Pro',
            'amount_cents' => $amount,
            'status' => 'active',
            'renews_at' => now()->subHour(),
        ]);
    }

    public function test_dry_run_changes_nothing(): void
    {
        $sub = $this->createDueSubscription();
        $originalRenewsAt = $sub->renews_at->toISOString();
        $charges = 0;

        $this->app->instance(BillingGateway::class, new class($charges) extends BillingGateway
        {
            public function __construct(private int &$charges) {}

            public function chargeSubscription(Subscription $subscription): void
            {
                $this->charges++;
            }
        });

        $this->artisan('renew:subscriptions', ['--dry-run' => true])->assertExitCode(0);

        $this->assertSame(0, $charges);
        $this->assertSame(0, RenewalInvoice::count());
        $this->assertSame($originalRenewsAt, $sub->fresh()->renews_at->toISOString());
        $this->assertNull($sub->fresh()->last_renewed_at);
    }

    public function test_one_failed_record_does_not_stop_the_rest_and_returns_non_zero(): void
    {
        $sub1 = $this->createDueSubscription();
        $sub2 = $this->createDueSubscription();
        $sub3 = $this->createDueSubscription();

        $failingId = $sub2->id;

        $this->app->instance(BillingGateway::class, new class($failingId) extends BillingGateway
        {
            public function __construct(private int $failingId) {}

            public function chargeSubscription(Subscription $subscription): void
            {
                if ($subscription->id === $this->failingId) {
                    throw new RuntimeException('Card declined');
                }
            }
        });

        $this->artisan('renew:subscriptions', ['--chunk' => 2])->assertExitCode(1);

        $this->assertSame(2, RenewalInvoice::count());
        $this->assertNotNull($sub1->fresh()->last_renewed_at);
        $this->assertNull($sub2->fresh()->last_renewed_at);
        $this->assertNotNull($sub3->fresh()->last_renewed_at);
    }

    public function test_only_one_of_two_parallel_runs_executes(): void
    {
        $sub = $this->createDueSubscription();
        $charges = 0;

        $this->app->instance(BillingGateway::class, new class($charges) extends BillingGateway
        {
            public function __construct(private int &$charges) {}

            public function chargeSubscription(Subscription $subscription): void
            {
                $this->charges++;
            }
        });

        $lock = Cache::lock('renew:subscriptions', 60);
        $this->assertTrue($lock->get());

        try {
            $this->artisan('renew:subscriptions')->assertExitCode(2);
            $this->assertSame(0, $charges);
            $this->assertSame(0, RenewalInvoice::count());
        } finally {
            $lock->release();
        }

        // Once lock is released, a normal run succeeds.
        $this->artisan('renew:subscriptions')->assertExitCode(0);
        $this->assertSame(1, $charges);
        $this->assertSame(1, RenewalInvoice::count());
        $this->assertNotNull($sub->fresh()->last_renewed_at);
    }

    public function test_second_run_does_not_renew_again(): void
    {
        $this->createDueSubscription();
        $this->createDueSubscription();

        $charges = 0;
        $this->app->instance(BillingGateway::class, new class($charges) extends BillingGateway
        {
            public function __construct(private int &$charges) {}

            public function chargeSubscription(Subscription $subscription): void
            {
                $this->charges++;
            }
        });

        $this->artisan('renew:subscriptions')->assertExitCode(0);
        $this->artisan('renew:subscriptions')->assertExitCode(0);

        $this->assertSame(2, $charges);
        $this->assertSame(2, RenewalInvoice::count());
    }
}
