<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealEstateRelationshipTest extends TestCase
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

    public function test_owner_property_visits_and_contract_relationships(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $visit = Visit::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
        ]);
        $contract = Contract::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
        ]);

        $this->assertTrue($property->owner->is($owner));
        $this->assertTrue($owner->properties->contains($property));
        $this->assertTrue($visit->property->is($property));
        $this->assertTrue($visit->client->is($client));
        $this->assertTrue($client->visits->contains($visit));
        $this->assertTrue($contract->property->is($property));
        $this->assertTrue($contract->client->is($client));
        $this->assertTrue($property->contracts->contains($contract));
        $this->assertTrue($client->contracts->contains($contract));
    }

    public function test_real_estate_seeder_creates_expected_records(): void
    {
        Visit::query()->delete();
        Contract::query()->delete();
        Property::query()->delete();
        User::query()->delete();

        $this->seed();

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(5, User::where('role', 'owner')->count());
        $this->assertSame(10, User::where('role', 'client')->count());
        $this->assertSame(20, Property::count());
        $this->assertSame(15, Visit::count());
        $this->assertSame(10, Contract::count());
    }
}
