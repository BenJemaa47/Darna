<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use App\Notifications\RealEstateNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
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

    public function test_visit_request_notifies_property_owner(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($client)->post(route('visits.store'), [
            'property_id' => $property->id,
            'visit_date' => now()->addDay()->format('Y-m-d H:i:s'),
            'notes' => 'Afternoon visit',
        ])->assertRedirect();

        Notification::assertSentTo($owner, RealEstateNotification::class);
        Notification::assertCount(1);
    }

    public function test_accept_and_reject_visit_notifications_go_to_client(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $visit = Visit::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'status' => 'pending',
        ]);

        $this->actingAs($owner)->patch(route('visits.accept', $visit))->assertRedirect();
        Notification::assertSentTo($client, RealEstateNotification::class);

        Notification::fake();
        $rejectVisit = Visit::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'status' => 'pending',
        ]);
        $this->actingAs($owner)->patch(route('visits.reject', $rejectVisit))->assertRedirect();
        Notification::assertSentTo($client, RealEstateNotification::class);
    }

    public function test_client_cancellation_notifies_owner(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id]);
        $visit = Visit::factory()->create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'status' => 'pending',
        ]);

        $this->actingAs($client)->patch(route('visits.cancel', $visit))->assertRedirect();
        Notification::assertSentTo($owner, RealEstateNotification::class);
    }

    public function test_property_publication_notifies_admin(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('properties.store'), [
            'title' => 'Villa notification test',
            'description' => 'Test property description.',
            'type' => 'villa',
            'transaction_type' => 'sale',
            'price' => 350000,
            'surface' => 180,
            'address' => 'Test address',
            'city' => 'Tunis',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'status' => 'available',
        ])->assertRedirect();

        Notification::assertSentTo($admin, RealEstateNotification::class);
    }

    public function test_contract_creation_and_cancellation_notify_client(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);
        $property = Property::factory()->create(['owner_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)->post(route('contracts.store'), [
            'property_id' => $property->id,
            'client_id' => $client->id,
            'contract_type' => 'rent',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'amount' => 1800,
            'status' => 'active',
        ])->assertRedirect();

        $contract = Contract::where('property_id', $property->id)->firstOrFail();
        Notification::assertSentTo($client, RealEstateNotification::class);

        Notification::fake();
        $this->actingAs($owner)->patch(route('contracts.cancel', $contract))->assertRedirect();
        Notification::assertSentTo($client, RealEstateNotification::class);
    }

    public function test_notification_center_supports_read_mark_all_and_delete(): void
    {
        $user = User::factory()->create();
        $notification = new RealEstateNotification('Test title', 'Test message', route('dashboard'));
        $user->notify($notification);

        $databaseNotification = $user->notifications()->firstOrFail();

        $this->actingAs($user)->get(route('notifications.index'))->assertOk()->assertSee('Test title');
        $this->actingAs($user)->patch(route('notifications.read', $databaseNotification))->assertRedirect();
        $this->assertNotNull($databaseNotification->fresh()->read_at);

        $user->notify(new RealEstateNotification('Second', 'Second message', route('dashboard')));
        $this->actingAs($user)->patch(route('notifications.read-all'))->assertRedirect();
        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());

        $this->actingAs($user)->delete(route('notifications.destroy', $databaseNotification))->assertRedirect();
        $this->assertDatabaseMissing('notifications', ['id' => $databaseNotification->id]);
    }

    public function test_user_cannot_open_or_delete_another_users_notification(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $owner->notify(new RealEstateNotification('Private', 'Private message', route('dashboard')));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($other)->get(route('notifications.open', $notification))->assertForbidden();
        $this->actingAs($other)->delete(route('notifications.destroy', $notification))->assertForbidden();
    }

    public function test_guest_cannot_access_notification_center(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }
}
