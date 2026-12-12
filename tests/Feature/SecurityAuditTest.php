<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_landing_page_loads_available_database_properties(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create([
            'owner_id' => $owner->id,
            'status' => 'available',
            'title' => 'QA Available Villa',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('QA Available Villa')
            ->assertSee(route('properties.show', $property));
    }

    public function test_admin_cannot_assign_property_to_non_owner(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin)->post(route('properties.store'), [
            'owner_id' => $client->id,
            'title' => 'Invalid owner assignment',
            'description' => 'Description',
            'type' => 'apartment',
            'transaction_type' => 'rent',
            'price' => 1000,
            'surface' => 80,
            'address' => 'Test address',
            'city' => 'Tunis',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'status' => 'available',
        ])->assertSessionHasErrors('owner_id');

        $this->assertDatabaseMissing('properties', ['title' => 'Invalid owner assignment']);
    }

    public function test_property_with_contract_history_cannot_be_deleted(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        Contract::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
        ]);

        $this->actingAs($owner)->delete(route('properties.destroy', $property))->assertRedirect();
        $this->assertDatabaseHas('properties', ['id' => $property->id]);
    }

    public function test_admin_can_delete_user_with_related_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        Property::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $owner))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $owner->id]);
    }

    public function test_admin_cannot_delete_current_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_public_search_form_targets_property_listing_filters(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('properties.index'))
            ->assertSee('name="city"', false)
            ->assertSee('name="transaction_type"', false);
    }
}
