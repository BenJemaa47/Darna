<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\ContractAction;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,owner,client'],
        ]);

        $users = User::query()
            ->when(! empty($validated['search']), function ($query) use ($validated): void {
                $search = $validated['search'];
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })
            ->when(! empty($validated['role']), fn ($query) => $query->where('role', $validated['role']))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', ['users' => $users, 'filters' => $validated]);
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        return view('admin.users-show', ['managedUser' => $user->loadCount(['properties', 'visits', 'contracts'])]);
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users-edit', ['managedUser' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($request->user()->is($user)) {
            abort(403, 'Administrators cannot change their own role or account details.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,owner,client'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($request->user()->is($user)) {
            abort(403, 'Administrators cannot change their own role.');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:admin,owner,client'],
        ]);

        if ($user->role === 'admin'
            && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'The last active administrator cannot be demoted.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'User role updated successfully.');
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($request->user()->is($user)) {
            abort(403, 'Administrators cannot deactivate themselves.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'The last active administrator cannot be deactivated.');
        }

        $user->update(['is_active' => false]);

        return back()->with('success', 'User account deactivated.');
    }

    public function activate(User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $user->update(['is_active' => true]);

        return back()->with('success', 'User account activated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->role === 'admin' && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'The last active administrator cannot be deleted.');
        }

        DB::transaction(function () use ($user): void {
            $contractIds = $user->contracts()->pluck('id');
            $ownedContractIds = Contract::where('owner_id', $user->id)
                ->orWhere('created_by', $user->id)
                ->pluck('id');

            ContractAction::whereIn('contract_id', $contractIds)
                ->orWhereIn('contract_id', $ownedContractIds)
                ->delete();

            Contract::whereIn('id', $contractIds)
                ->orWhereIn('id', $ownedContractIds)
                ->delete();

            Visit::where('client_id', $user->id)
                ->orWhereHas('property', fn ($query) => $query->where('owner_id', $user->id))
                ->delete();

            $user->properties()->delete();
            $user->notifications()->delete();
            $user->delete();
        });

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
