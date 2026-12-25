<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_items', function (Blueprint $table) {
            $table->id();
            $table->string('partner_id')->unique();
            $table->string('name');
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        Schema::create('import_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('cursor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_checkpoints');
        Schema::dropIfExists('partner_items');
    }
};
