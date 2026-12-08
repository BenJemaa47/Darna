<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Models\Visit;
use App\Notifications\RealEstateNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,accepted,rejected,completed,cancelled'],
            'date' => ['nullable', 'date'],
            'property' => ['nullable', 'string', 'max:255'],
            'owner' => ['nullable', 'string', 'max:255'],
            'period' => ['nullable', 'in:upcoming,previous,all'],
        ]);

        $visits = Visit::query()
            ->with(['property.owner', 'client'])
            ->when($user->role === 'client', fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === 'owner', fn ($query) => $query->whereHas('property', fn ($query) => $query->where('owner_id', $user->id)))
            ->when(! empty($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->when(! empty($validated['date']), fn ($query) => $query->whereDate('visit_date', $validated['date']))
            ->when(! empty($validated['property']), fn ($query) => $query->whereHas('property', fn ($query) => $query->where('title', 'like', '%'.$validated['property'].'%')))
            ->when($user->role === 'admin' && ! empty($validated['owner']), fn ($query) => $query->whereHas('property.owner', fn ($query) => $query->where('name', 'like', '%'.$validated['owner'].'%')))
            ->when(($validated['period'] ?? 'all') === 'upcoming', fn ($query) => $query->where('visit_date', '>=', now())->whereIn('status', ['pending', 'accepted']))
            ->when(($validated['period'] ?? 'all') === 'previous', fn ($query) => $query->where(function ($query) {
                $query->where('visit_date', '<', now())->orWhereIn('status', ['rejected', 'completed', 'cancelled']);
            }))
            ->latest('visit_date')
            ->paginate(12)
            ->withQueryString();

        return view('visits.index', ['visits' => $visits, 'filters' => $validated]);
    }

    public function store(StoreVisitRequest $request): RedirectResponse
    {
        $this->authorize('create', Visit::class);

        $visit = Visit::create([
            'property_id' => $request->integer('property_id'),
            'client_id' => $request->user()->id,
            'visit_date' => $request->input('visit_date'),
            'notes' => $request->validated('notes'),
            'status' => 'pending',
        ]);

        $visit->load(['property.owner', 'client']);
        $visit->property->owner->notify(new RealEstateNotification(
            'New visit request',
            $request->user()->name.' requested a visit for '.$visit->property->title.'.',
            route('visits.index', ['status' => 'pending']),
        ));

        return redirect()->route('client.dashboard')->with('success', 'Visit request submitted successfully.');
    }

    public function cancel(Request $request, Visit $visit): RedirectResponse
    {
        $this->authorize('cancel', $visit);

        $visit->update(['status' => 'cancelled']);
        $visit->load(['property.owner', 'client']);
        $visit->property->owner->notify(new RealEstateNotification(
            'Visit request cancelled',
            $visit->client->name.' cancelled a visit for '.$visit->property->title.'.',
            route('visits.index', ['status' => 'cancelled']),
        ));

        return back()->with('success', 'Visit request cancelled.');
    }

    public function accept(Request $request, Visit $visit): RedirectResponse
    {
        $this->authorize('accept', $visit);

        $visit->update(['status' => 'accepted']);
        $visit->load(['property', 'client']);
        $visit->client->notify(new RealEstateNotification(
            'Visit accepted',
            'Your visit request for '.$visit->property->title.' was accepted.',
            route('visits.index', ['status' => 'accepted']),
        ));

        return back()->with('success', 'Visit request accepted.');
    }

    public function reject(Request $request, Visit $visit): RedirectResponse
    {
        $this->authorize('reject', $visit);

        $visit->update(['status' => 'rejected']);
        $visit->load(['property', 'client']);
        $visit->client->notify(new RealEstateNotification(
            'Visit rejected',
            'Your visit request for '.$visit->property->title.' was rejected.',
            route('visits.index', ['status' => 'rejected']),
        ));

        return back()->with('success', 'Visit request rejected.');
    }

    public function complete(Request $request, Visit $visit): RedirectResponse
    {
        $this->authorize('complete', $visit);

        $visit->update(['status' => 'completed']);

        return back()->with('success', 'Visit marked as completed.');
    }
}
