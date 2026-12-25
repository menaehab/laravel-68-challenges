<?php

namespace Tests\Feature;

use App\Enums\WorkOrderStatus;
use App\Models\Mechanic;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BikeRepairShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_counter_is_correct_after_every_transition(): void
    {
        $mechanic = Mechanic::create(['name' => 'Elena']);
        $actor = User::factory()->create();

        $order = WorkOrder::create([
            'mechanic_id' => $mechanic->id,
            'customer_name' => 'Sam',
            'bike_model' => 'Trek Domane',
            'status' => WorkOrderStatus::Received,
            'priority' => 'high',
        ]);

        $this->assertSame(1, $mechanic->fresh()->open_orders_count);

        $order->transitionTo(WorkOrderStatus::Diagnosed, $actor);
        $this->assertSame(1, $mechanic->fresh()->open_orders_count);

        $order->transitionTo(WorkOrderStatus::InRepair, $actor);
        $this->assertSame(1, $mechanic->fresh()->open_orders_count);

        $order->transitionTo(WorkOrderStatus::Ready, $actor);
        $this->assertSame(1, $mechanic->fresh()->open_orders_count);

        $order->transitionTo(WorkOrderStatus::PickedUp, $actor);
        $this->assertSame(0, $mechanic->fresh()->open_orders_count);
    }

    public function test_forbidden_transition_changes_nothing(): void
    {
        $mechanic = Mechanic::create(['name' => 'Marco']);
        $actor = User::factory()->create();

        $order = WorkOrder::create([
            'mechanic_id' => $mechanic->id,
            'customer_name' => 'Alex',
            'bike_model' => 'Canyon Grail',
            'status' => WorkOrderStatus::Received,
        ]);

        $this->actingAs($actor)
            ->postJson("/api/work-orders/{$order->id}/transition", [
                'status' => 'picked_up',
            ])
            ->assertStatus(422);

        $this->assertSame(WorkOrderStatus::Received, $order->fresh()->status);
        $this->assertSame(1, $mechanic->fresh()->open_orders_count);
        $this->assertSame(0, $order->histories()->count());
    }

    public function test_search_with_several_filters_works(): void
    {
        $m1 = Mechanic::create(['name' => 'Elena']);
        $m2 = Mechanic::create(['name' => 'Marco']);

        WorkOrder::create([
            'mechanic_id' => $m1->id,
            'customer_name' => 'C1',
            'bike_model' => 'Trek Checkpoint',
            'status' => WorkOrderStatus::Received,
            'priority' => 'high',
        ]);
        WorkOrder::create([
            'mechanic_id' => $m1->id,
            'customer_name' => 'C2',
            'bike_model' => 'Trek Domane',
            'status' => WorkOrderStatus::Diagnosed,
            'priority' => 'normal',
        ]);
        WorkOrder::create([
            'mechanic_id' => $m2->id,
            'customer_name' => 'C3',
            'bike_model' => 'Specialized Tarmac',
            'status' => WorkOrderStatus::Received,
            'priority' => 'high',
        ]);

        $response = $this->getJson("/api/work-orders?mechanic_id={$m1->id}&priority=high&bike_model=Trek")
            ->assertOk();

        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Trek Checkpoint', $response->json('data.0.bike_model'));
    }

    public function test_history_records_from_to_and_who(): void
    {
        $mechanic = Mechanic::create(['name' => 'Elena']);
        $actor = User::factory()->create();

        $order = WorkOrder::create([
            'mechanic_id' => $mechanic->id,
            'customer_name' => 'Maya',
            'bike_model' => 'Giant Defy',
            'status' => WorkOrderStatus::Received,
        ]);

        $this->actingAs($actor)
            ->postJson("/api/work-orders/{$order->id}/transition", [
                'status' => 'diagnosed',
                'note' => 'Needs new chain',
            ])
            ->assertOk();

        $history = $order->histories()->first();
        $this->assertNotNull($history);
        $this->assertSame('received', $history->from_status);
        $this->assertSame('diagnosed', $history->to_status);
        $this->assertSame($actor->id, $history->changed_by);
        $this->assertSame('Needs new chain', $history->note);
    }
}
