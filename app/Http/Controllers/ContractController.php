<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Contract;
use App\Models\ContractAction;
use App\Models\Property;
use App\Models\User;
use App\Notifications\RealEstateNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Contract::class);

        $validated = $request->validate([
            'status' => ['nullable', 'in:draft,pending,approved,rejected,signed,cancelled,expired'],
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

        $contract = DB::transaction(function () use ($validated, $request): Contract {
            $property = Property::lockForUpdate()->findOrFail($validated['property_id']);

            $contract = Contract::create([
                ...$validated,
                'owner_id' => $property->owner_id,
                'created_by' => $request->user()->id,
                'status' => 'draft',
            ]);

            $this->recordAction($contract, $request->user(), 'created', null, 'draft');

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
            $contract->update($request->safe()->except(['status', 'property_id']));
            $this->recordAction($contract, $request->user(), 'updated', $contract->status, $contract->status);
        });

        return redirect()->route('contracts.index')->with('success', 'Contract updated successfully.');
    }

    public function complete(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('cancel', $contract);

        if (in_array($contract->status, ['draft', 'pending', 'approved', 'rejected'], true)) {
            return back()->with('error', 'Use the workflow actions to approve and sign this contract.');
        }

        DB::transaction(function () use ($request, $contract): void {
            $contract->update(['status' => 'signed', 'signed_at' => now()]);
            $contract->property()->lockForUpdate()->firstOrFail()->update(['status' => 'available']);
            $this->recordAction($contract, $request->user(), 'completed', $contract->getOriginal('status'), 'signed');
        });

        return back()->with('success', 'Contract marked as completed.');
    }

    public function submit(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('submit', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $from = $contract->status;
            $contract->update(['status' => 'pending']);
            $this->recordAction($contract, $request->user(), 'submitted', $from, 'pending');
        });

        return back()->with('success', 'Contract submitted for approval.');
    }

    public function approve(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('approve', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $contract->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);
            $this->recordAction($contract, $request->user(), 'approved', 'pending', 'approved');
        });

        $contract->load(['property', 'client', 'owner']);
        $contract->client->notify(new RealEstateNotification('Contract approved', 'A contract for '.$contract->property->title.' was approved.', route('contracts.show', $contract)));

        return back()->with('success', 'Contract approved.');
    }

    public function reject(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('reject', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $contract->update(['status' => 'rejected']);
            $this->recordAction($contract, $request->user(), 'rejected', 'pending', 'rejected');
        });

        return back()->with('success', 'Contract rejected.');
    }

    public function sign(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('sign', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $field = $request->user()->role === 'owner' ? 'owner_signed_at' : 'client_signed_at';
            $contract->update([$field => now()]);

            $contract->refresh();
            if ($contract->owner_signed_at && $contract->client_signed_at) {
                $contract->update(['status' => 'signed', 'signed_at' => now()]);
                $property = $contract->property()->lockForUpdate()->firstOrFail();
                $property->update([
                    'status' => $contract->contract_type === 'rent' ? 'rented' : 'sold',
                ]);
                $this->recordAction($contract, $request->user(), 'signed', 'approved', 'signed');
            } else {
                $this->recordAction($contract, $request->user(), 'signed', 'approved', 'approved');
            }
        });

        return back()->with('success', 'Contract signed successfully.');
    }

    public function cancel(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('cancel', $contract);

        DB::transaction(function () use ($request, $contract): void {
            $contract->update(['status' => 'cancelled']);
            $contract->property()->lockForUpdate()->firstOrFail()->update(['status' => 'available']);
            $this->recordAction($contract, $request->user(), 'cancelled', $contract->getOriginal('status'), 'cancelled');
        });

        $contract->load(['property', 'client']);
        $contract->client->notify(new RealEstateNotification(
            'Contract cancelled',
            'The '.$contract->contract_type.' contract for '.$contract->property->title.' was cancelled.',
            route('contracts.show', $contract),
        ));

        return back()->with('success', 'Contract cancelled.');
    }

    private function recordAction(Contract $contract, User $actor, string $action, ?string $fromStatus, ?string $toStatus, ?string $note = null): void
    {
        ContractAction::create([
            'contract_id' => $contract->id,
            'actor_id' => $actor->id,
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'note' => $note,
        ]);
    }
}
