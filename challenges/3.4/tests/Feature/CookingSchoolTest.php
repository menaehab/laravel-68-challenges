<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\Chef;
use App\Models\ChefProfile;
use App\Models\CookingClass;
use App\Models\Student;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CookingSchoolTest extends TestCase
{
    use RefreshDatabase;

    public function test_campus_gets_its_classes_through_has_many_through(): void
    {
        $paris = Campus::create(['name' => 'Paris Campus', 'city' => 'Paris']);
        $lyon = Campus::create(['name' => 'Lyon Campus', 'city' => 'Lyon']);

        $chefParis = Chef::create(['campus_id' => $paris->id, 'name' => 'Chef Marie']);
        $chefLyon = Chef::create(['campus_id' => $lyon->id, 'name' => 'Chef Paul']);

        $classParis = CookingClass::create([
            'chef_id' => $chefParis->id,
            'title' => 'French Pastry',
            'scheduled_at' => now()->addWeek(),
        ]);

        CookingClass::create([
            'chef_id' => $chefLyon->id,
            'title' => 'Lyonnaise Sauces',
            'scheduled_at' => now()->addWeek(),
        ]);

        $this->assertTrue(method_exists($paris, 'cookingClasses'), 'Campus::cookingClasses() is not defined.');
        $this->assertSame([$classParis->id], $paris->cookingClasses->pluck('id')->all());

        // Optional profile works when absent and when present
        $this->assertTrue(method_exists($chefParis, 'profile'), 'Chef::profile() is not defined.');
        $this->assertNull($chefParis->profile);

        ChefProfile::create([
            'chef_id' => $chefParis->id,
            'bio' => 'Award-winning pastry chef',
            'specialty' => 'Pastry',
        ]);
        $this->assertSame('Pastry', $chefParis->fresh()->profile->specialty);
    }

    public function test_duplicate_booking_is_not_added(): void
    {
        $campus = Campus::create(['name' => 'Rome Campus', 'city' => 'Rome']);
        $chef = Chef::create(['campus_id' => $campus->id, 'name' => 'Chef Luca']);
        $class = CookingClass::create([
            'chef_id' => $chef->id,
            'title' => 'Fresh Pasta',
            'scheduled_at' => now()->addDays(5),
        ]);
        $student = Student::create(['name' => 'Elena', 'email' => 'elena@example.com']);

        $this->postJson("/api/classes/{$class->id}/bookings", [
            'student_id' => $student->id,
            'paid_amount' => 120.00,
            'status' => 'booked',
        ])->assertSuccessful();

        $this->postJson("/api/classes/{$class->id}/bookings", [
            'student_id' => $student->id,
            'paid_amount' => 120.00,
            'status' => 'booked',
        ])->assertSuccessful();

        $count = DB::table('cooking_class_student')
            ->where('cooking_class_id', $class->id)
            ->where('student_id', $student->id)
            ->count();

        $this->assertSame(1, $count);
    }

    public function test_cancelling_booking_keeps_the_student(): void
    {
        $campus = Campus::create(['name' => 'Tokyo Campus', 'city' => 'Tokyo']);
        $chef = Chef::create(['campus_id' => $campus->id, 'name' => 'Chef Kenji']);
        $class = CookingClass::create([
            'chef_id' => $chef->id,
            'title' => 'Ramen Mastery',
            'scheduled_at' => now()->addDays(3),
        ]);
        $student = Student::create(['name' => 'Haruto', 'email' => 'haruto@example.com']);

        $this->postJson("/api/classes/{$class->id}/bookings", [
            'student_id' => $student->id,
            'paid_amount' => 95.00,
        ])->assertSuccessful();

        $this->deleteJson("/api/classes/{$class->id}/bookings/{$student->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('cooking_class_student', [
            'cooking_class_id' => $class->id,
            'student_id' => $student->id,
        ]);

        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }

    public function test_deleting_chef_with_classes_is_rejected(): void
    {
        $campus = Campus::create(['name' => 'Madrid Campus', 'city' => 'Madrid']);
        $chef = Chef::create(['campus_id' => $campus->id, 'name' => 'Chef Sofia']);
        CookingClass::create([
            'chef_id' => $chef->id,
            'title' => 'Tapas Night',
            'scheduled_at' => now()->addDays(2),
        ]);

        $this->expectException(QueryException::class);

        $chef->delete();
    }

    public function test_students_count_per_class_is_correct(): void
    {
        $campus = Campus::create(['name' => 'London Campus', 'city' => 'London']);
        $chef = Chef::create(['campus_id' => $campus->id, 'name' => 'Chef Gordon']);

        $c1 = CookingClass::create([
            'chef_id' => $chef->id,
            'title' => 'Beef Wellington',
            'scheduled_at' => now()->addDays(4),
        ]);
        $c2 = CookingClass::create([
            'chef_id' => $chef->id,
            'title' => 'Souffle',
            'scheduled_at' => now()->addDays(6),
        ]);

        $s1 = Student::create(['name' => 'Student 1', 'email' => 's1@example.com']);
        $s2 = Student::create(['name' => 'Student 2', 'email' => 's2@example.com']);

        $this->postJson("/api/classes/{$c1->id}/bookings", ['student_id' => $s1->id, 'paid_amount' => 100])->assertSuccessful();
        $this->postJson("/api/classes/{$c1->id}/bookings", ['student_id' => $s2->id, 'paid_amount' => 100])->assertSuccessful();

        $response = $this->getJson('/api/classes');
        $response->assertStatus(200);

        $byId = collect($response->json())->keyBy('id');
        $this->assertSame(2, $byId[$c1->id]['students_count']);
        $this->assertSame(0, $byId[$c2->id]['students_count']);
    }
}
