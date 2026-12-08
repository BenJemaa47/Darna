<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Notifications\RealEstateNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Contract::class);

        $validated = $request->validate([
            'status' => ['nullable', 'in:active,completed,cancelled'],
            'contract_type' => ['nullable', 'in:rent,sale'],
            'property' => ['nullable', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'owner' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $contracts = Contract::query()
            ->with(['property.owner', 'client'])
            ->when($user->role === 'client', fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === 'owner', fn ($query) => $query->whereHas('property', fn ($query) => $query->where('owner_id', $user->id)))
            ->when(! empty($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->when(! empty($validated['contract_type']), fn ($query) => $query->where('contract_type', $validated['contract_type']))
            ->when(! empty($validated['property']), fn ($query) => $query->whereHas('property', fn ($query) => $query->where('title', 'like', '%'.$validated['property'].'%')->orWhere('city', 'like', '%'.$validated['property'].'%')))
            ->when(! empty($validated['client']), fn ($query) => $query->whereHas('client', fn ($query) => $query->where('name', 'like', '%'.$validated['client'].'%')))
            ->when($user->role === 'admin' && ! empty($validated['owner']), fn ($query) => $query->whereHas('property.owner', fn ($query) => $query->where('name', 'like', '%'.$validated['owner'].'%')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('contracts.index', ['contracts' => $contracts, 'filters' => $validated]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Contract::class);

        $properties = Property::query()
            ->where('status', 'available')
            ->when($request->user()->role === 'owner', fn ($query) => $query->where('owner_id', $request->user()->id))
            ->latest()
            ->get();

        $clients = User::query()->where('role', 'client')->orderBy('name')->get();

        return view('contracts.create', compact('properties', 'clients'));
    }

    public function store(StoreContractRequest $request): RedirectResponse
    {
        $this->authorize('create', Contract::class);

        $validated = $request->validated();

        $contract = DB::transaction(function () use ($validated): Contract {
            $property = Property::lockForUpdate()->findOrFail($validated['property_id']);

            if ($validated['status'] === 'active'
                && Contract::where('property_id', $property->id)->where('status', 'active')->exists()) {
                throw ValidationException::withMessages([
                    'property_id' => 'This property already has an active contract.',
                ]);
            }

            $contract = Contract::create($validated);

            if ($contract->status === 'active') {
                $property->update([
                    'status' => $contract->contract_type === 'rent' ? 'rented' : 'sold',
                ]);
            }

            return $contract;
        });

        $contract->load(['property', 'client']);
        $contract->client->notify(new RealEstateNotification(
            'New contract created',
            'A '.$contract->contract_type.' contract was created for '.$contract->property->title.'.',
            route('contracts.show', $contract),
        ));

        return redirect()->route('contracts.index')->with('success', 'Contract created successfully.');
    }

    public function show(Contract $contract): View
    {
        $this->authorize('view', $contract);

        return view('contracts.show', ['contract' => $contract->load(['property.owner', 'client'])]);
    }

    public function edit(Contract $contract): View
    {
        $this->authorize('update', $contract);

        $properties = $contract->property()->where(function ($query) use ($contract): void {
            $query->where('status', 'available')->orWhere('id', $contract->property_id);
        })->get();

        $clients = User::query()->where('role', 'client')->orderBy('name')->get();

        return view('contracts.edit', compact('contract', 'properties', 'clients'));
    }

    public function update(UpdateContractRequest $request, Contract $contract): RedirectResponse
    {
        $this->authorize('update', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $contract->update($request->validated());
            $this->syncPropertyStatusAfterContractChange($contract);
        });

        return redirect()->route('contracts.index')->with('success', 'Contract updated successfully.');
    }

    public function complete(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('complete', $contract);

        DB::transaction(function () use ($contract): void {
            $contract->update(['status' => 'completed']);
            $this->syncPropertyStatusAfterContractChange($contract);
        });

        return back()->with('success', 'Contract marked as completed.');
    }

    public function cancel(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('cancel', $contract);

        DB::transaction(function () use ($contract): void {
            $contract->update(['status' => 'cancelled']);
            $this->syncPropertyStatusAfterContractChange($contract);
        });

        $contract->load(['property', 'client']);
        $contract->client->notify(new RealEstateNotification(
            'Contract cancelled',
            'The '.$contract->contract_type.' contract for '.$contract->property->title.' was cancelled.',
            route('contracts.show', $contract),
        ));

        return back()->with('success', 'Contract cancelled.');
    }

    private function syncPropertyStatusAfterContractChange(Contract $contract): void
    {
        $property = $contract->property()->lockForUpdate()->firstOrFail();

        $activeContract = $property->contracts()
            ->where('status', 'active')
            ->latest('updated_at')
            ->first();

        if ($activeContract) {
            $property->update([
                'status' => $activeContract->contract_type === 'rent' ? 'rented' : 'sold',
            ]);
        } else {
            $property->update(['status' => 'available']);
        }
    }
}
