<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('price_cents');
            $table->unsignedTinyInteger('meals_per_week')->default(3);
            $table->timestamps();
        });

        Schema::create('meal_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_plan_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('active');
            $table->timestamp('next_delivery_at');
            $table->timestamp('last_renewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('meal_renewals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_subscription_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount_cents');
            $table->date('delivery_date');
            $table->timestamps();

            $table->unique(['meal_subscription_id', 'delivery_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_renewals');
        Schema::dropIfExists('meal_subscriptions');
        Schema::dropIfExists('meal_plans');
    }
};
