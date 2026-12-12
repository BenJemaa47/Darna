<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use App\Models\User;
use App\Notifications\RealEstateNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $validatedFilters = $request->validate([
            'city' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:apartment,house,villa,land,commercial'],
            'transaction_type' => ['nullable', 'in:sale,rent'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'min_surface' => ['nullable', 'numeric', 'min:0'],
            'max_surface' => ['nullable', 'numeric', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:latest,views'],
        ]);

        $properties = Property::query()
            ->with('owner')
            ->when($request->user()?->role !== 'admin', fn ($query) => $query->where('status', 'available'))
            ->when($request->user()?->role === 'owner', fn ($query) => $query->where('owner_id', $request->user()->id))
            ->filter($validatedFilters)
            ->when(($validatedFilters['sort'] ?? 'latest') === 'views', fn ($query) => $query->orderByDesc('views')->orderByDesc('created_at'), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('properties.index', compact('properties', 'validatedFilters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function map(Request $request): View
    {
        $validatedFilters = $request->validate([
            'city' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:apartment,house,villa,land,commercial'],
            'transaction_type' => ['nullable', 'in:sale,rent'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $properties = Property::query()
            ->with('owner:id,name')
            ->where('status', 'available')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [30.20, 37.55])
            ->whereBetween('longitude', [7.40, 11.70])
            ->filter($validatedFilters)
            ->latest()
            ->get([
                'id', 'owner_id', 'title', 'description', 'image_path', 'type',
                'transaction_type', 'price', 'surface', 'address', 'city',
                'postal_code', 'latitude', 'longitude', 'bedrooms', 'bathrooms', 'status',
            ]);

        return view('properties.map', compact('properties', 'validatedFilters'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Property::class);

        return view('properties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $this->authorize('create', Property::class);

        $validated = $request->validated();
        $ownerId = $request->user()->role === 'admin'
            ? ($validated['owner_id'] ?? $request->user()->id)
            : $request->user()->id;

        unset($validated['owner_id']);
        $validated['owner_id'] = $ownerId;

        $image = $validated['image'] ?? null;
        unset($validated['image']);
        if ($image) {
            $validated['image_path'] = $image->store('properties', 'public');
        }

        $property = Property::create($validated);

        if ($property->status === 'available') {
            foreach (User::where('role', 'admin')->get() as $admin) {
                $admin->notify(new RealEstateNotification(
                    'New property published',
                    'A new property, '.$property->title.', was published.',
                    route('properties.show', $property),
                ));
            }
        }

        $dashboard = $request->user()->role === 'admin' ? 'admin.dashboard' : 'owner.dashboard';

        return redirect()->route($dashboard)->with('success', 'Property created successfully.');
    }

    // /**
    //  * Display the specified resource.
    //  */
    public function show(Property $property): View
    {
        $user = request()->user();

        if ($property->status !== 'available'
            && (! $user || (! in_array($user->role, ['admin'], true) && $property->owner_id !== $user->id))) {
            abort(404);
        }

        if ($user) {
            $this->authorize('view', $property);
        }

        $property->increment('views');

        return view('properties.show', ['property' => $property->load('owner')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property): View
    {
        $this->authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);
        $validated = $request->validated();
        $image = $validated['image'] ?? null;
        unset($validated['image']);

        if ($image) {
            if ($property->image_path) {
                Storage::disk('public')->delete($property->image_path);
            }
            $validated['image_path'] = $image->store('properties', 'public');
        }

        $property->update($validated);

        $dashboard = $request->user()->role === 'admin' ? 'admin.dashboard' : 'owner.dashboard';

        return redirect()->route($dashboard)->with('success', 'Property updated successfully.');
    }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $this->authorize('delete', $property);

        if ($property->contracts()->exists()) {
            return back()->with('error', 'This property cannot be deleted because it has contract history.');
        }

        if ($property->image_path) {
            Storage::disk('public')->delete($property->image_path);
        }

        $property->delete();

        $dashboard = $request->user()->role === 'admin' ? 'admin.dashboard' : 'owner.dashboard';

        return redirect()->route($dashboard)->with('success', 'Property deleted successfully.');
    }
}
