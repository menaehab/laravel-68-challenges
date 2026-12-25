<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TODO: Create the `plans` table (id, name, monthly_price, timestamps)
        // and the `members` table (id, plan_id FK -> plans.id, name, email unique, status default 'active', timestamps).
    }

    public function down(): void
    {
        // TODO: Drop `members` then `plans`.
    }
};
