<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('partner_id')->unique();
            $table->string('name');
            $table->unsignedInteger('total_units')->default(1);
            $table->timestamps();
        });

        Schema::create('channel_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('event_id')->unique();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('guest_name');
            $table->unsignedInteger('units')->default(1);
            $table->date('check_in');
            $table->date('check_out');
            $table->timestamps();
        });

        Schema::create('sync_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('cursor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_checkpoints');
        Schema::dropIfExists('channel_bookings');
        Schema::dropIfExists('rooms');
    }
};
