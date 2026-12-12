<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractManagementTest extends TestCase
{
    use RefreshDatabase;

    private function contractData(Property $property, User $client, array $overrides = []): array
    {
        return array_merge([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'contract_type' => 'rent',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'amount' => 1500,
        ], $overrides);
    }

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_owner_can_create_rental_contract_and_property_becomes_rented(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client))
            ->assertRedirect(route('contracts.index'));

        $this->assertDatabaseHas('contracts', ['property_id' => $property->id, 'client_id' => $client->id, 'status' => 'draft']);
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'status' => 'available']);
    }

    public function test_owner_cannot_delete_property_with_contract_history(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        Contract::create($this->contractData($property, $client));

        $this->actingAs($owner)
            ->delete(route('properties.destroy', $property))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('properties', ['id' => $property->id]);
    }

    public function test_owner_cannot_create_contract_for_another_owner_property(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $otherOwner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $otherOwner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client))
            ->assertSessionHasErrors('property_id');
    }

    public function test_client_cannot_create_contract(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($client)->post(route('contracts.store'), $this->contractData($property, $client))
            ->assertForbidden();
    }

    public function test_sale_contract_requires_no_end_date(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client, [
            'contract_type' => 'sale',
            'end_date' => null,
        ]))->assertRedirect(route('contracts.index'));

        $this->assertDatabaseHas('properties', ['id' => $property->id, 'status' => 'available']);
    }

    public function test_sale_contract_rejects_end_date(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client, [
            'contract_type' => 'sale',
            'end_date' => now()->addYear()->format('Y-m-d'),
        ]))->assertSessionHasErrors('end_date');
    }

    public function test_rental_end_date_must_be_after_start_date(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client, [
            'end_date' => now()->subDay()->format('Y-m-d'),
        ]))->assertSessionHasErrors('end_date');
    }

    public function test_unavailable_property_rejects_new_contract(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'sold']);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client))
            ->assertSessionHasErrors('property_id');
    }

    public function test_property_cannot_have_two_contracts_in_progress(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'rented']);

        Contract::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'status' => 'draft',
        ]);

        $this->actingAs($owner)->post(route('contracts.store'), $this->contractData($property, $client))
            ->assertSessionHasErrors('property_id');
    }

    public function test_cancelled_contract_returns_property_to_available_when_no_active_contract_remains(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'rented']);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'contract_type' => 'rent',
            'status' => 'draft',
        ]);

        $this->actingAs($owner)->patch(route('contracts.cancel', $contract))->assertRedirect();

        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'status' => 'available']);
    }

    public function test_completed_contract_without_new_active_contract_makes_property_available(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'sold']);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'contract_type' => 'sale',
            'status' => 'draft',
        ]);

        $this->actingAs($owner)->patch(route('contracts.cancel', $contract))->assertRedirect();

        $this->assertDatabaseHas('properties', ['id' => $property->id, 'status' => 'available']);
    }

    public function test_client_cannot_view_another_clients_contract(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $contract = Contract::factory()->create(['client_id' => $otherClient->id]);

        $this->actingAs($client)->get(route('contracts.show', $contract))->assertForbidden();
    }

    public function test_admin_can_view_and_complete_any_contract(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('contracts.show', $contract))->assertOk();
        $this->actingAs($admin)->patch(route('contracts.approve', $contract))->assertRedirect();
        $this->actingAs($owner)->patch(route('contracts.sign', $contract))->assertRedirect();
        $this->actingAs($client)->patch(route('contracts.sign', $contract))->assertRedirect();
        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'signed']);
    }
}
