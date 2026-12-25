<?php

namespace Tests\Feature;

use App\Services\EmailNotificationChannel;
use App\Services\InvoiceNotifier;
use App\Services\OrderNotifier;
use App\Services\SmsNotificationChannel;
use ReflectionClass;
use Tests\TestCase;

class ContextualBindingTest extends TestCase
{
    public function test_each_consumer_gets_its_own_implementation(): void
    {
        $orderNotifier = $this->app->make(OrderNotifier::class);
        $invoiceNotifier = $this->app->make(InvoiceNotifier::class);

        $this->assertInstanceOf(SmsNotificationChannel::class, $orderNotifier->channel());
        $this->assertInstanceOf(EmailNotificationChannel::class, $invoiceNotifier->channel());
    }

    public function test_both_send_on_the_correct_channel(): void
    {
        $orderNotifier = $this->app->make(OrderNotifier::class);
        $invoiceNotifier = $this->app->make(InvoiceNotifier::class);

        $orderResult = $orderNotifier->notify('+15550100', 'Order #42 shipped');
        $invoiceResult = $invoiceNotifier->notify('billing@example.com', 'Invoice #42 attached');

        $this->assertSame('sms', $orderResult['channel']);
        $this->assertSame('+15550100', $orderResult['recipient']);

        $this->assertSame('email', $invoiceResult['channel']);
        $this->assertSame('billing@example.com', $invoiceResult['recipient']);
    }

    public function test_no_new_operator_inside_consumers(): void
    {
        foreach ([OrderNotifier::class, InvoiceNotifier::class] as $class) {
            $reflection = new ReflectionClass($class);
            $source = file_get_contents((string) $reflection->getFileName());

            $this->assertDoesNotMatchRegularExpression(
                '/\bnew\s+[A-Za-z_\\\\]/',
                (string) $source,
                "{$class} must rely on dependency injection and not instantiate dependencies with `new`."
            );
        }
    }
}
