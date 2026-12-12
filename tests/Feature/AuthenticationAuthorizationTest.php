<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_client_by_default_and_redirects(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nadia Ben Salah',
            'email' => 'nadia@example.tn',
            'phone' => '+216 22 123 456',
            'role' => 'client',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'nadia@example.tn', 'role' => 'client']);
    }

    public function test_registration_cannot_create_an_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Unauthorized Admin',
            'email' => 'unauthorized@example.tn',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'unauthorized@example.tn', 'role' => 'client']);
    }

    public function test_role_dashboards_reject_other_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/owner/dashboard')->assertForbidden();
    }

    public function test_owner_can_only_update_their_own_property(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $otherOwner = User::factory()->create(['role' => 'owner']);
        $ownedProperty = Property::factory()->create(['owner_id' => $owner->id]);
        $otherProperty = Property::factory()->create(['owner_id' => $otherOwner->id]);

        $this->actingAs($owner)->get(route('properties.edit', $ownedProperty))->assertOk();
        $this->actingAs($owner)->get(route('properties.edit', $otherProperty))->assertForbidden();
    }

    public function test_client_cannot_access_admin_user_management(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.users.role', $admin), ['role' => 'client'])
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }

    public function test_logout_invalidates_the_session(): void
    {
        $user = User::factory()->create(['role' => 'client']);

        $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
