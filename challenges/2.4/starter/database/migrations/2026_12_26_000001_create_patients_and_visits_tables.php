<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TODO: Create `patients` (id, code unique, name, date_of_birth nullable, timestamps)
        // and `visits` (id, patient_id FK -> patients.id, visited_at, notes nullable, timestamps)
        // with a composite index on (patient_id, visited_at).
    }

    public function down(): void
    {
        // TODO: Drop `visits` then `patients`.
    }
};
