<?php

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LendingLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_required_route_names_exist(): void
    {
        $required = [
            'members.show',
            'members.loans.show',
            'members.loans.store',
            'members.loans.return',
            'reports.overdue-loans',
        ];

        foreach ($required as $name) {
            $this->assertTrue(Route::has($name), "Expected route '{$name}' to be defined.");
        }
    }

    public function test_show_member_returns_member_and_their_loans(): void
    {
        $member = Member::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $member->loans()->create([
            'book_title' => 'Clean Code',
            'due_at' => now()->addDays(7),
        ]);

        $response = $this->getJson("/api/members/{$member->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Alice'])
            ->assertJsonCount(1, 'loans');
    }

    public function test_create_loan_returns_201(): void
    {
        $member = Member::create(['name' => 'Alice', 'email' => 'alice@example.com']);

        $response = $this->postJson("/api/members/{$member->id}/loans", [
            'book_title' => 'Refactoring',
            'due_at' => now()->addDays(14)->toDateTimeString(),
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['book_title' => 'Refactoring', 'member_id' => $member->id]);

        $this->assertDatabaseHas('loans', [
            'member_id' => $member->id,
            'book_title' => 'Refactoring',
        ]);
    }

    public function test_loan_requested_under_wrong_member_returns_404(): void
    {
        $alice = Member::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $bob = Member::create(['name' => 'Bob', 'email' => 'bob@example.com']);

        $bobsLoan = $bob->loans()->create([
            'book_title' => 'DDD',
            'due_at' => now()->addDays(5),
        ]);

        $this->getJson("/api/members/{$alice->id}/loans/{$bobsLoan->id}")
            ->assertStatus(404);

        $this->getJson("/api/members/{$bob->id}/loans/{$bobsLoan->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $bobsLoan->id]);
    }

    public function test_returning_a_loan_sets_returned_at_and_returning_twice_gives_422(): void
    {
        $member = Member::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $loan = $member->loans()->create([
            'book_title' => 'Clean Architecture',
            'due_at' => now()->addDays(3),
        ]);

        $first = $this->patchJson("/api/members/{$member->id}/loans/{$loan->id}/return");
        $first->assertStatus(200);

        $loan->refresh();
        $this->assertNotNull($loan->returned_at);

        $second = $this->patchJson("/api/members/{$member->id}/loans/{$loan->id}/return");
        $second->assertStatus(422);
    }

    public function test_overdue_report_filters_loans_and_rejects_negative_days(): void
    {
        $member = Member::create(['name' => 'Alice', 'email' => 'alice@example.com']);

        // Overdue by 10 days (unreturned)
        $veryOverdue = $member->loans()->create([
            'book_title' => 'Old Loan',
            'due_at' => now()->subDays(10),
        ]);

        // Overdue by 2 days (unreturned)
        $slightlyOverdue = $member->loans()->create([
            'book_title' => 'Recent Overdue',
            'due_at' => now()->subDays(2),
        ]);

        // Already returned
        $member->loans()->create([
            'book_title' => 'Returned Loan',
            'due_at' => now()->subDays(12),
            'returned_at' => now()->subDays(1),
        ]);

        // Not overdue yet
        $member->loans()->create([
            'book_title' => 'Future Loan',
            'due_at' => now()->addDays(5),
        ]);

        $this->getJson('/api/reports/overdue-loans?days=-1')
            ->assertStatus(422);

        $response = $this->getJson('/api/reports/overdue-loans?days=5');
        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $veryOverdue->id]);

        $allOverdue = $this->getJson('/api/reports/overdue-loans');
        $allOverdue->assertStatus(200);
        $ids = array_column($allOverdue->json(), 'id');
        sort($ids);
        $this->assertSame([$veryOverdue->id, $slightlyOverdue->id], $ids);
    }
}
