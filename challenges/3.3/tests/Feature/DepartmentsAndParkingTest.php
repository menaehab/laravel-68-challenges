<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\ParkingSpot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DepartmentsAndParkingTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_without_spot_returns_null_without_errors(): void
    {
        $dept = Department::create(['name' => 'Engineering']);
        $employee = Employee::create(['department_id' => $dept->id, 'name' => 'Sam']);

        $this->assertTrue(method_exists($employee, 'parkingSpot'), 'Employee::parkingSpot() is not defined.');
        $this->assertNull($employee->parkingSpot);
    }

    public function test_has_many_through_returns_only_that_departments_spots(): void
    {
        $eng = Department::create(['name' => 'Engineering']);
        $hr = Department::create(['name' => 'HR']);

        $e1 = Employee::create(['department_id' => $eng->id, 'name' => 'Alice']);
        $e2 = Employee::create(['department_id' => $eng->id, 'name' => 'Bob']);
        $e3 = Employee::create(['department_id' => $hr->id, 'name' => 'Carol']);

        ParkingSpot::create(['employee_id' => $e1->id, 'code' => 'A-01']);
        ParkingSpot::create(['employee_id' => $e3->id, 'code' => 'B-01']);

        $this->assertTrue(method_exists($eng, 'parkingSpots'), 'Department::parkingSpots() is not defined.');

        $codes = $eng->parkingSpots->pluck('code')->all();
        $this->assertSame(['A-01'], $codes);
    }

    public function test_show_department_returns_employees_count_and_zero_when_empty(): void
    {
        $emptyDept = Department::create(['name' => 'Legal']);
        $eng = Department::create(['name' => 'Engineering']);

        $e1 = Employee::create(['department_id' => $eng->id, 'name' => 'Alice']);
        Employee::create(['department_id' => $eng->id, 'name' => 'Bob']);
        ParkingSpot::create(['employee_id' => $e1->id, 'code' => 'A-01']);

        $this->getJson("/api/departments/{$emptyDept->id}")
            ->assertStatus(200)
            ->assertJsonPath('employees_count', 0)
            ->assertJsonCount(0, 'parking_spots');

        $this->getJson("/api/departments/{$eng->id}")
            ->assertStatus(200)
            ->assertJsonPath('employees_count', 2)
            ->assertJsonCount(1, 'parking_spots')
            ->assertJsonFragment(['code' => 'A-01']);
    }

    public function test_query_count_stays_fixed(): void
    {
        $small = Department::create(['name' => 'Small']);
        $s1 = Employee::create(['department_id' => $small->id, 'name' => 'E1']);
        ParkingSpot::create(['employee_id' => $s1->id, 'code' => 'S-01']);

        $large = Department::create(['name' => 'Large']);
        for ($i = 1; $i <= 10; $i++) {
            $emp = Employee::create(['department_id' => $large->id, 'name' => "Emp {$i}"]);
            ParkingSpot::create(['employee_id' => $emp->id, 'code' => "L-{$i}"]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson("/api/departments/{$small->id}")->assertStatus(200);
        $smallCount = count(DB::getQueryLog());

        DB::flushQueryLog();
        $this->getJson("/api/departments/{$large->id}")->assertStatus(200);
        $largeCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame($smallCount, $largeCount);
        $this->assertLessThanOrEqual(4, $largeCount);
    }
}
