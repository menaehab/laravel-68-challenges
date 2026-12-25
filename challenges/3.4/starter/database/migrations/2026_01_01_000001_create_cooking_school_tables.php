<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city');
            $table->timestamps();
        });

        Schema::create('chefs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('chef_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chef_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('bio');
            $table->string('specialty');
            $table->timestamps();
        });

        Schema::create('cooking_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chef_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->timestamp('scheduled_at');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamps();
        });

        Schema::create('cooking_class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooking_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('booked');
            $table->decimal('paid_amount', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['cooking_class_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cooking_class_student');
        Schema::dropIfExists('students');
        Schema::dropIfExists('cooking_classes');
        Schema::dropIfExists('chef_profiles');
        Schema::dropIfExists('chefs');
        Schema::dropIfExists('campuses');
    }
};
