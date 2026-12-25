<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Http\Controllers\PaymentController;
use App\Services\StripePaymentGateway;
use ReflectionClass;
use ReflectionNamedType;
use Tests\TestCase;

class InterfaceBindingTest extends TestCase
{
    public function test_container_returns_the_bound_implementation(): void
    {
        $resolved = $this->app->make(PaymentGateway::class);

        $this->assertInstanceOf(StripePaymentGateway::class, $resolved);
    }

    public function test_gateway_can_be_swapped_for_a_fake_in_tests(): void
    {
        $fake = new class implements PaymentGateway
        {
            public function charge(int $amountCents, string $currency = 'USD'): array
            {
                return [
                    'provider' => 'fake',
                    'amount_cents' => $amountCents,
                    'currency' => $currency,
                    'status' => 'charged',
                ];
            }
        };

        $this->app->instance(PaymentGateway::class, $fake);

        $this->postJson('/api/payments', [
            'amount_cents' => 2500,
            'currency' => 'EUR',
        ])
            ->assertOk()
            ->assertJson([
                'provider' => 'fake',
                'amount_cents' => 2500,
                'currency' => 'EUR',
                'status' => 'charged',
            ]);
    }

    public function test_controller_depends_only_on_the_interface(): void
    {
        $reflection = new ReflectionClass(PaymentController::class);
        $constructor = $reflection->getConstructor();

        $this->assertNotNull($constructor, 'PaymentController must declare a constructor.');

        $params = $constructor->getParameters();
        $this->assertCount(1, $params);

        $type = $params[0]->getType();
        $this->assertInstanceOf(ReflectionNamedType::class, $type);
        $this->assertSame(PaymentGateway::class, $type->getName());
    }
}
