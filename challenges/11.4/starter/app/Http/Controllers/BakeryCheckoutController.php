<?php

namespace App\Http\Controllers;

use App\Services\KitchenAlertSender;
use App\Services\Payments\PaymentMethodFactory;
use App\Services\ReceiptSender;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BakeryCheckoutController extends Controller
{
    public function __construct(
        private readonly PaymentMethodFactory $paymentFactory,
        private readonly SettingsService $settings,
        private readonly ReceiptSender $receiptSender,
        private readonly KitchenAlertSender $kitchenAlertSender,
    ) {}

    public function store(Request $request): JsonResponse
    {
        // TODO:
        // 1. Validate subtotal_cents, payment_method (cash|card|wallet), customer_email (422 on invalid).
        // 2. Compute tax_cents from SettingsService::getInt('tax_rate_percent', 10).
        // 3. Process payment via PaymentMethodFactory::make($method)->pay($totalCents).
        // 4. Send receipt via ReceiptSender and alert via KitchenAlertSender.
        // 5. Return 200 JSON with payment_method, subtotal_cents, tax_cents, total_cents, receipt_channel, alert_channel.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
