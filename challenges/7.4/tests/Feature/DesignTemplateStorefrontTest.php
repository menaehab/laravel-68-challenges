<?php

namespace Tests\Feature;

use App\Models\Designer;
use App\Models\Template;
use App\Models\User;
use App\ValueObjects\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignTemplateStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_designer_hides_templates_and_restore_brings_them_back(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $designer = Designer::create(['name' => 'Maya', 'email' => 'maya@design.test']);

        $template = Template::create([
            'designer_id' => $designer->id,
            'title' => 'Landing Kit',
            'price' => Money::fromDecimal('49.99'),
            'is_published' => true,
        ]);

        $this->getJson('/api/storefront/templates')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $template->id);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/designers/{$designer->id}")
            ->assertNoContent();

        $this->getJson('/api/storefront/templates')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/admin/designers/{$designer->id}/restore")
            ->assertOk();

        $this->getJson('/api/storefront/templates')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $template->id);
    }

    public function test_trashed_listing_is_admin_only(): void
    {
        $regularUser = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);

        $designer = Designer::create(['name' => 'Rami', 'email' => 'rami@design.test']);
        $designer->delete();

        $this->actingAs($regularUser, 'sanctum')
            ->getJson('/api/admin/designers/trashed')
            ->assertForbidden();

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/designers/trashed')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $designer->id);
    }

    public function test_force_delete_removes_designer_permanently(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $designer = Designer::create(['name' => 'Ziad', 'email' => 'ziad@design.test']);
        $designer->delete();

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/designers/{$designer->id}/force")
            ->assertNoContent();

        $this->assertDatabaseMissing('designers', ['id' => $designer->id]);
    }

    public function test_cart_total_is_exact_to_the_piaster(): void
    {
        $designer = Designer::create(['name' => 'Hana', 'email' => 'hana@design.test']);

        $t1 = Template::create([
            'designer_id' => $designer->id,
            'title' => 'Icon Set',
            'price' => Money::fromDecimal('0.10'),
            'is_published' => true,
        ]);

        $t2 = Template::create([
            'designer_id' => $designer->id,
            'title' => 'Font Pack',
            'price' => Money::fromDecimal('0.20'),
            'is_published' => true,
        ]);

        $response = $this->postJson('/api/cart/total', [
            'items' => [
                ['template_id' => $t1->id, 'quantity' => 1],
                ['template_id' => $t2->id, 'quantity' => 1],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('total_piasters', 30)
            ->assertJsonPath('total_decimal', '0.30');
    }
}
