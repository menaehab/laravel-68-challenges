<?php

namespace Tests\Feature;

use Tests\TestCase;

class CustomRuleAndMessagesTest extends TestCase
{
    public function test_valid_national_id_passes(): void
    {
        // 1995-05-15 -> century 2, YY=95, MM=05, DD=15
        $response = $this->postJson('/api/verify-identity', [
            'full_name' => 'Youssef Mahmoud',
            'national_id' => '29505150101234',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'verified')
            ->assertJsonPath('national_id', '29505150101234');
    }

    public function test_impossible_birth_date_fails(): void
    {
        // 1995-02-30 (Feb 30 does not exist)
        $feb30 = $this->postJson('/api/verify-identity', [
            'full_name' => 'Youssef Mahmoud',
            'national_id' => '29502300101234',
        ]);

        $feb30->assertUnprocessable()
            ->assertJsonValidationErrors(['national_id']);

        // Month 13 does not exist
        $month13 = $this->postJson('/api/verify-identity', [
            'full_name' => 'Youssef Mahmoud',
            'national_id' => '29513150101234',
        ]);

        $month13->assertUnprocessable()
            ->assertJsonValidationErrors(['national_id']);
    }

    public function test_bail_gives_one_error_per_field(): void
    {
        // Short invalid string triggers size:14 AND EgyptianNationalId if bail is missing
        $response = $this->postJson('/api/verify-identity', [
            'full_name' => '',
            'national_id' => '123',
        ]);

        $response->assertUnprocessable();

        $errors = $response->json('errors');
        $this->assertCount(1, $errors['full_name']);
        $this->assertCount(1, $errors['national_id']);
    }

    public function test_messages_use_friendly_attribute_names(): void
    {
        $response = $this->postJson('/api/verify-identity', [
            'full_name' => 'Al',
            'national_id' => '29502300101234',
        ]);

        $response->assertUnprocessable();

        $errors = $response->json('errors');
        $this->assertStringContainsString('Full Name', $errors['full_name'][0]);
        $this->assertStringContainsString('Egyptian National ID', $errors['national_id'][0]);
    }
}
