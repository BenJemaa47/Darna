<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacContractWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_owner_submits_draft_and_admin_approves_pending_contract(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'status' => 'draft',
        ]);

        $this->actingAs($owner)->patch(route('contracts.submit', $contract))->assertRedirect();
        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'pending']);

        $this->actingAs($admin)->patch(route('contracts.approve', $contract))->assertRedirect();
        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'approved', 'approved_by' => $admin->id]);
    }

    public function test_client_cannot_approve_and_unrelated_owner_cannot_sign(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $otherOwner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'status' => 'approved',
        ]);

        $this->actingAs($client)->patch(route('contracts.approve', $contract))->assertForbidden();
        $this->actingAs($otherOwner)->patch(route('contracts.sign', $contract))->assertForbidden();
    }

    public function test_both_signatures_make_contract_signed_and_signed_contract_cannot_be_updated(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'owner_id' => $owner->id,
            'created_by' => $owner->id,
            'client_id' => $client->id,
            'status' => 'approved',
        ]);

        $this->actingAs($owner)->patch(route('contracts.sign', $contract))->assertRedirect();
        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'approved']);

        $this->actingAs($client)->patch(route('contracts.sign', $contract))->assertRedirect();
        $this->assertDatabaseHas('contracts', ['id' => $contract->id, 'status' => 'signed']);

        $this->actingAs($owner)->put(route('contracts.update', $contract), [
            'client_id' => $client->id,
            'contract_type' => 'sale',
            'start_date' => now()->format('Y-m-d'),
            'amount' => 100,
        ])->assertForbidden();
    }
}
