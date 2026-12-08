<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitManagementTest extends TestCase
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

    public function test_client_can_book_available_property_visit(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($client)->post(route('visits.store'), [
            'property_id' => $property->id,
            'visit_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'notes' => 'Please visit in the afternoon.',
        ])
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('visits', [
            'property_id' => $property->id,
            'client_id' => $client->id,
            'status' => 'pending',
        ]);
    }

    public function test_past_visit_date_is_rejected(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['status' => 'available']);

        $this->actingAs($client)->post(route('visits.store'), [
            'property_id' => $property->id,
            'visit_date' => now()->subDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('visit_date');
    }

    public function test_unavailable_property_cannot_receive_visit(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['status' => 'sold']);

        $this->actingAs($client)->post(route('visits.store'), [
            'property_id' => $property->id,
            'visit_date' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('property_id');
    }

    public function test_conflicting_appointment_is_rejected(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['status' => 'available']);
        $visitDate = now()->addDays(3)->setSeconds(0);

        Visit::factory()->create([
            'property_id' => $property->id,
            'status' => 'accepted',
            'visit_date' => $visitDate,
        ]);

        $this->actingAs($client)->post(route('visits.store'), [
            'property_id' => $property->id,
            'visit_date' => $visitDate->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('visit_date');
    }

    public function test_client_can_cancel_owned_pending_visit(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $visit = Visit::factory()->create(['client_id' => $client->id, 'status' => 'pending']);

        $this->actingAs($client)->patch(route('visits.cancel', $visit))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('visits', ['id' => $visit->id, 'status' => 'cancelled']);
    }

    public function test_client_cannot_cancel_another_clients_visit(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $visit = Visit::factory()->create(['client_id' => $otherClient->id, 'status' => 'pending']);

        $this->actingAs($client)->patch(route('visits.cancel', $visit))->assertForbidden();
    }

    public function test_owner_can_accept_reject_and_complete_owned_visits(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $visit = Visit::factory()->create(['property_id' => $property->id, 'status' => 'pending']);

        $this->actingAs($owner)->patch(route('visits.accept', $visit))->assertRedirect();
        $this->assertDatabaseHas('visits', ['id' => $visit->id, 'status' => 'accepted']);

        $this->actingAs($owner)->patch(route('visits.complete', $visit))->assertRedirect();
        $this->assertDatabaseHas('visits', ['id' => $visit->id, 'status' => 'completed']);

        $rejectedVisit = Visit::factory()->create(['property_id' => $property->id, 'status' => 'pending']);
        $this->actingAs($owner)->patch(route('visits.reject', $rejectedVisit))->assertRedirect();
        $this->assertDatabaseHas('visits', ['id' => $rejectedVisit->id, 'status' => 'rejected']);
    }

    public function test_owner_cannot_manage_another_owners_visit(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $otherOwner = User::factory()->create(['role' => 'owner']);
        $property = Property::factory()->create(['owner_id' => $otherOwner->id]);
        $visit = Visit::factory()->create(['property_id' => $property->id, 'status' => 'pending']);

        $this->actingAs($owner)->patch(route('visits.accept', $visit))->assertForbidden();
    }

    public function test_admin_can_view_and_manage_all_visits(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $visit = Visit::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)->get(route('visits.index'))->assertOk()->assertSee($visit->property->title);
        $this->actingAs($admin)->patch(route('visits.accept', $visit))->assertRedirect();
        $this->assertDatabaseHas('visits', ['id' => $visit->id, 'status' => 'accepted']);
    }
}
