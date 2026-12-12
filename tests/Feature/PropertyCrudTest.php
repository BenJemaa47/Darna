<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPropertyData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Appartement Ennasr',
            'description' => 'Appartement lumineux proche des commodités.',
            'type' => 'apartment',
            'transaction_type' => 'rent',
            'price' => 1200,
            'surface' => 95,
            'address' => '12 avenue Palestine',
            'city' => 'Tunis',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'status' => 'available',
        ], $overrides);
    }

    public function test_owner_can_create_property(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $response = $this->actingAs($owner)->post(route('properties.store'), $this->validPropertyData());

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertDatabaseHas('properties', ['owner_id' => $owner->id, 'title' => 'Appartement Ennasr']);
    }

    public function test_client_cannot_create_property(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->post(route('properties.store'), $this->validPropertyData())
            ->assertForbidden();
    }

    public function test_owner_can_update_and_delete_owned_property(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'title' => 'Old title']);

        $this->actingAs($owner)
            ->put(route('properties.update', $property), $this->validPropertyData(['title' => 'Updated title']))
            ->assertRedirect(route('owner.dashboard'));

        $this->assertDatabaseHas('properties', ['id' => $property->id, 'title' => 'Updated title']);

        $this->actingAs($owner)->delete(route('properties.destroy', $property))->assertRedirect(route('owner.dashboard'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_owner_cannot_update_another_owner_property(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $otherOwner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $otherOwner->id]);

        $this->actingAs($owner)
            ->put(route('properties.update', $property), $this->validPropertyData())
            ->assertForbidden();
    }

    public function test_admin_can_update_and_delete_any_property(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($admin)
            ->put(route('properties.update', $property), $this->validPropertyData(['title' => 'Admin update']))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->delete(route('properties.destroy', $property))->assertRedirect(route('admin.dashboard'));
    }

    public function test_listing_only_shows_available_properties(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);

        Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available', 'title' => 'Available Villa']);
        Property::factory()->create(['owner_id' => $owner->id, 'status' => 'rented', 'title' => 'Rented Villa']);
        Property::factory()->create(['owner_id' => $owner->id, 'status' => 'sold', 'title' => 'Sold Villa']);

        $this->actingAs($client)
            ->get(route('properties.index'))
            ->assertOk()
            ->assertSee('Available Villa')
            ->assertDontSee('Rented Villa')
            ->assertDontSee('Sold Villa');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('properties.index'))
            ->assertOk()
            ->assertSee('Available Villa')
            ->assertSee('Rented Villa')
            ->assertSee('Sold Villa');
    }

    public function test_listing_supports_combined_filters_and_pagination(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $owner = User::factory()->create(['role' => 'owner']);

        Property::factory()->count(15)->create([
            'owner_id' => $owner->id,
            'city' => 'Sousse',
            'type' => 'villa',
            'transaction_type' => 'rent',
            'price' => 2500,
            'surface' => 220,
            'bedrooms' => 4,
            'status' => 'available',
        ]);

        Property::factory()->create([
            'owner_id' => $owner->id,
            'city' => 'Tunis',
            'type' => 'apartment',
            'transaction_type' => 'sale',
            'price' => 300000,
            'surface' => 80,
            'bedrooms' => 2,
            'status' => 'available',
        ]);

        $this->actingAs($client)->get(route('properties.index', [
            'city' => 'Sousse',
            'type' => 'villa',
            'transaction_type' => 'rent',
            'min_price' => 2000,
            'max_price' => 3000,
            'min_surface' => 200,
            'max_surface' => 250,
            'bedrooms' => 4,
        ]))->assertOk()->assertSee('Sousse')->assertSee('Showing')->assertSee('Next');

        $this->assertNotEmpty($this->actingAs($client)->get(route('properties.index'))->content());
    }

    public function test_property_listing_can_sort_by_most_viewed(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $lessViewed = Property::factory()->create(['owner_id' => $owner->id, 'title' => 'Less viewed', 'views' => 10, 'status' => 'available']);
        $mostViewed = Property::factory()->create(['owner_id' => $owner->id, 'title' => 'Most viewed', 'views' => 250, 'status' => 'available']);

        $response = $this->get(route('properties.index', ['sort' => 'views']));

        $response->assertOk();
        $response->assertSeeInOrder(['Most viewed', 'Less viewed']);
    }

    public function test_showing_property_increments_view_count(): void
    {
        $property = Property::factory()->create(['views' => 7, 'status' => 'available']);

        $response = $this->get(route('properties.show', $property));

        $response->assertOk();
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'views' => 8]);
    }

    public function test_property_validation_rejects_negative_values(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('properties.store'), $this->validPropertyData(['price' => -1, 'surface' => -10]))
            ->assertSessionHasErrors(['price', 'surface']);
    }
}
