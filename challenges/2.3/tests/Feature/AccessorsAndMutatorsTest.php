<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AccessorsAndMutatorsTest extends TestCase
{
    use RefreshDatabase;

    public function test_raw_database_email_is_lowercased_and_trimmed(): void
    {
        $contact = Contact::create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => '  Ada.Lovelace@Example.COM  ',
        ]);

        $rawEmail = DB::table('contacts')->where('id', $contact->id)->value('email');
        $this->assertSame('ada.lovelace@example.com', $rawEmail);
    }

    public function test_formatted_phone_is_stored_as_digits_only(): void
    {
        $contact = Contact::create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'phone' => '+1 (555) 234-5678',
        ]);

        $rawPhone = DB::table('contacts')->where('id', $contact->id)->value('phone');
        $this->assertSame('15552345678', $rawPhone);
    }

    public function test_full_name_has_no_extra_spaces(): void
    {
        $contact = Contact::create([
            'first_name' => '  Alan  ',
            'last_name' => '  Turing  ',
        ]);

        $this->assertSame('Alan Turing', $contact->full_name);

        $onlyFirst = Contact::create([
            'first_name' => 'Cher',
            'last_name' => null,
        ]);

        $this->assertSame('Cher', $onlyFirst->full_name);
    }

    public function test_null_values_cause_no_error(): void
    {
        $contact = Contact::create([
            'first_name' => null,
            'last_name' => null,
            'email' => null,
            'phone' => null,
        ]);

        $fresh = $contact->fresh();

        $this->assertNull($fresh->email);
        $this->assertNull($fresh->phone);
        $this->assertSame('', $fresh->full_name);
    }
}
