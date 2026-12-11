<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'User role updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->properties()->exists() || $user->visits()->exists() || $user->contracts()->exists()) {
            return back()->with('error', 'This user cannot be deleted while owned properties, visits, or contracts exist.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
