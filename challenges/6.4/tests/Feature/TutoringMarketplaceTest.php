<?php

namespace Tests\Feature;

use App\Models\Tutor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutoringMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tutor_signup_and_updating_with_same_email_succeeds(): void
    {
        $create = $this->postJson('/api/tutors', [
            'name' => 'Dr. Mona',
            'email' => 'mona@tutors.test',
            'subjects' => ['Math', 'Physics'],
            'hourly_rate' => 250,
        ]);

        $create->assertCreated()
            ->assertJsonPath('email', 'mona@tutors.test');

        $tutor = Tutor::where('email', 'mona@tutors.test')->firstOrFail();

        $update = $this->putJson("/api/tutors/{$tutor->id}", [
            'name' => 'Dr. Mona Khaled',
            'email' => 'mona@tutors.test',
            'subjects' => ['Math', 'Physics', 'Calculus'],
            'hourly_rate' => 300,
        ]);

        $update->assertOk()
            ->assertJsonPath('name', 'Dr. Mona Khaled')
            ->assertJsonPath('hourly_rate', 300);
    }

    public function test_past_lesson_time_gives_422_and_writes_nothing(): void
    {
        $tutor = Tutor::create([
            'name' => 'Ahmed',
            'email' => 'ahmed@tutors.test',
            'subjects' => ['Math'],
            'hourly_rate' => 200,
        ]);

        $response = $this->postJson("/api/tutors/{$tutor->id}/lessons", [
            'student_name' => 'Karim',
            'subject' => 'Math',
            'scheduled_at' => now()->subHour()->toDateTimeString(),
            'duration_minutes' => 60,
        ]);

        $response->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors' => ['scheduled_at']]);

        $this->assertDatabaseCount('lessons', 0);
    }

    public function test_subject_tutor_lacks_and_bad_duration_give_422(): void
    {
        $tutor = Tutor::create([
            'name' => 'Sara',
            'email' => 'sara@tutors.test',
            'subjects' => ['Chemistry'],
            'hourly_rate' => 220,
        ]);

        $response = $this->postJson("/api/tutors/{$tutor->id}/lessons", [
            'student_name' => 'Heba',
            'subject' => 'Biology',
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'duration_minutes' => 45,
        ]);

        $response->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors' => ['subject', 'duration_minutes']]);

        $this->assertDatabaseCount('lessons', 0);
    }

    public function test_valid_lesson_request_succeeds(): void
    {
        $tutor = Tutor::create([
            'name' => 'Tarek',
            'email' => 'tarek@tutors.test',
            'subjects' => ['English', 'French'],
            'hourly_rate' => 180,
        ]);

        $response = $this->postJson("/api/tutors/{$tutor->id}/lessons", [
            'student_name' => 'Zeinab',
            'subject' => 'English',
            'scheduled_at' => now()->addDays(2)->toDateTimeString(),
            'duration_minutes' => 90,
        ]);

        $response->assertCreated()
            ->assertJsonPath('subject', 'English')
            ->assertJsonPath('duration_minutes', 90);

        $this->assertDatabaseCount('lessons', 1);
    }
}
