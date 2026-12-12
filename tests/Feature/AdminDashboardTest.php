<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    public function test_only_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Admin dashboard');
        $this->actingAs($owner)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_dashboard_statistics_match_database_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $client = User::factory()->create(['role' => 'client']);

        Property::factory()->count(2)->create([
            'owner_id' => $owner->id,
            'status' => 'available',
            'transaction_type' => 'rent',
            'type' => 'apartment',
        ]);
        Property::factory()->create([
            'owner_id' => $owner->id,
            'status' => 'rented',
            'transaction_type' => 'sale',
            'type' => 'villa',
        ]);

        Visit::factory()->count(2)->create(['status' => 'pending']);
        Contract::factory()->count(2)->create(['status' => 'approved', 'contract_type' => 'rent']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Properties by status')
            ->assertSee('Visit requests')
            ->assertViewHas('statistics', function (array $statistics): bool {
                return $statistics['total_users'] === User::count()
                    && $statistics['owners'] === User::where('role', 'owner')->count()
                    && $statistics['clients'] === User::where('role', 'client')->count()
                    && $statistics['available_properties'] === Property::where('status', 'available')->count()
                    && $statistics['rented_properties'] === Property::where('status', 'rented')->count()
                    && $statistics['pending_visits'] === Visit::where('status', 'pending')->count()
                    && $statistics['pending_contracts'] === Contract::where('status', 'pending')->count()
                    && $statistics['active_contracts'] === Contract::whereIn('status', ['approved', 'signed'])->count();
            });
    }

    public function test_admin_can_search_and_filter_users_with_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Sami Admin']);
        User::factory()->count(25)->create(['role' => 'owner']);

        $this->actingAs($admin)->get(route('admin.users.index', [
            'search' => 'Sami',
            'role' => 'admin',
        ]))->assertOk()->assertSee('Sami Admin')->assertDontSee('No users match');

        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'owner']))
            ->assertOk()
            ->assertSee('Showing')
            ->assertSee('Next');
    }

    public function test_admin_can_view_edit_and_update_user_information(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $managedUser = User::factory()->create([
            'role' => 'client',
            'name' => 'Old Name',
            'email' => 'old@example.tn',
        ]);

        $this->actingAs($admin)->get(route('admin.users.show', $managedUser))->assertOk()->assertSee('Old Name');
        $this->actingAs($admin)->get(route('admin.users.edit', $managedUser))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $managedUser), [
            'name' => 'New Name',
            'email' => 'new@example.tn',
            'phone' => '+216 20 123 456',
            'role' => 'owner',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $managedUser->id,
            'name' => 'New Name',
            'email' => 'new@example.tn',
            'role' => 'owner',
        ]);
    }

    public function test_owner_cannot_manage_users(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $managedUser = User::factory()->create(['role' => 'client']);

        $this->actingAs($owner)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('admin.users.edit', $managedUser))->assertForbidden();
        $this->actingAs($owner)->patch(route('admin.users.role', $managedUser), ['role' => 'owner'])->assertForbidden();
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
    }
}
