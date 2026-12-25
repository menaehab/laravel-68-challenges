<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ClinicRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_code_is_generated_and_unique(): void
    {
        $p1 = Patient::create(['name' => 'John Smith', 'date_of_birth' => '1990-01-10']);
        $p2 = Patient::create(['name' => 'Jane Doe', 'date_of_birth' => '1988-05-20']);

        $this->assertNotEmpty($p1->code);
        $this->assertNotEmpty($p2->code);
        $this->assertNotSame($p1->code, $p2->code);
    }

    public function test_changing_patient_code_has_no_effect(): void
    {
        $patient = Patient::create(['name' => 'John Smith']);
        $originalCode = $patient->code;

        $patient->update(['code' => 'TAMPERED-001', 'name' => 'John Updated']);

        $fresh = $patient->fresh();
        $this->assertSame($originalCode, $fresh->code);
        $this->assertSame('John Updated', $fresh->name);
    }

    public function test_deleting_patient_removes_only_their_visits(): void
    {
        $p1 = Patient::create(['name' => 'Patient One']);
        $p2 = Patient::create(['name' => 'Patient Two']);

        $v1 = Visit::create(['patient_id' => $p1->id, 'visited_at' => now()->subDay(), 'notes' => 'Checkup']);
        $v2 = Visit::create(['patient_id' => $p1->id, 'visited_at' => now(), 'notes' => 'Follow-up']);
        $otherVisit = Visit::create(['patient_id' => $p2->id, 'visited_at' => now(), 'notes' => 'Other']);

        $p1->delete();

        $this->assertDatabaseMissing('patients', ['id' => $p1->id]);
        $this->assertDatabaseMissing('visits', ['id' => $v1->id]);
        $this->assertDatabaseMissing('visits', ['id' => $v2->id]);
        $this->assertDatabaseHas('visits', ['id' => $otherVisit->id]);
    }

    public function test_composite_index_exists_on_visits(): void
    {
        $this->assertTrue(Schema::hasTable('visits'), 'Table "visits" does not exist.');

        $indexes = Schema::getIndexes('visits');
        $hasCompositeIndex = false;

        foreach ($indexes as $index) {
            if (($index['columns'] ?? []) === ['patient_id', 'visited_at']) {
                $hasCompositeIndex = true;
                break;
            }
        }

        $this->assertTrue(
            $hasCompositeIndex,
            'Expected composite index on visits(patient_id, visited_at).'
        );
    }

    public function test_rollback_restores_previous_schema(): void
    {
        $this->assertTrue(Schema::hasTable('patients'));
        $this->assertTrue(Schema::hasTable('visits'));

        $this->artisan('migrate:rollback', ['--step' => 1])->assertExitCode(0);

        $this->assertFalse(Schema::hasTable('visits'));
        $this->assertFalse(Schema::hasTable('patients'));

        $this->artisan('migrate')->assertExitCode(0);

        $this->assertTrue(Schema::hasTable('patients'));
        $this->assertTrue(Schema::hasTable('visits'));
    }
}
