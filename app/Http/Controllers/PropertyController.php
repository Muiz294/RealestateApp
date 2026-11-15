<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
     public function index(Request $request)
    {
        $query = Property::with('user');

        /*
        |--------------------------------------------------------------------------
        | Search by location
        |--------------------------------------------------------------------------
        */

        if ($request->filled('location')) {
            $location = $request->input('location');

            $query->where(function ($q) use ($location) {
                $q->where('location', 'like', "%{$location}%")
                    ->orWhere('city', 'like', "%{$location}%")
                    ->orWhere('state', 'like', "%{$location}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Property type
        |--------------------------------------------------------------------------
        */

        if ($request->filled('property_type')) {
            $query->where(
                'property_type',
                $request->input('property_type')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sale / Rent
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $properties = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view(
            'properties.index',
            compact('properties')
        );
    }

    /**
     * Show the property creation form.
     */
     public function create()
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (!in_array(auth()->user()->role, ['agent', 'developer'])) {
        abort(403, 'Only agents and developers can list properties.');
    }

    return view('properties.create');
}

    /**
     * Store a new property.
     */
public function store(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (!in_array(auth()->user()->role, ['agent', 'developer'])) {
        abort(403, 'Only agents and developers can list properties.');
    }

    // existing validation...
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'status' => 'required|in:sale,rent',
        'property_type' => 'required|in:house,apartment,villa,duplex,land,commercial',
        'location' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'state' => 'required|string|max:255',
        'bedrooms' => 'nullable|integer|min:0',
        'bathrooms' => 'nullable|integer|min:0',
        'area' => 'nullable|numeric|min:0',

        'featured_image' => 'nullable|image|max:5120',

        'images' => 'nullable|array',
        'images.*' => 'image|max:5120',
    ]);

    $validated['user_id'] = auth()->id();

    $validated['slug'] = \Str::slug($validated['title']) . '-' . uniqid();

    /*
    |--------------------------------------------------------------------------
    | Featured Image
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('featured_image')) {
        $validated['featured_image'] =
            $request->file('featured_image')
                ->store('properties', 'public');
    }

    $property = Property::create($validated);

    /*
    |--------------------------------------------------------------------------
    | Additional Property Images
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('images')) {

        foreach ($request->file('images') as $image) {

            $path = $image->store('properties', 'public');

            $property->images()->create([
                'image' => $path,
            ]);
        }
    }

    return redirect()
        ->route('properties.show', $property)
        ->with('success', 'Property created successfully.');
}
    /**
     * Display a single property.
     */public function show(Property $property)
{
    // Load the property owner and ALL property images
    $property->load([
        'user',
        'images'
    ]);

    // Similar properties
    $similarProperties = Property::with('user')
        ->where('id', '!=', $property->id)
        ->where('property_type', $property->property_type)
        ->where('status', $property->status)
        ->latest()
        ->take(3)
        ->get();

    return view('properties.show', [
        'property' => $property,
        'similarProperties' => $similarProperties,
    ]);
}

    /**
     * Show the edit form.
     */public function edit(Property $property)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if ($property->user_id !== auth()->id()) {
        abort(403, 'You cannot edit this property.');
    }

    return view('properties.edit', compact('property'));
}


    /**
     * Update a property.
     */
public function update(Request $request, Property $property)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if ($property->user_id !== auth()->id()) {
        abort(403, 'You cannot update this property.');
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'status' => 'required|in:sale,rent',
        'property_type' => 'required|in:house,apartment,villa,duplex,land,commercial',
        'location' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'state' => 'required|string|max:255',
        'bedrooms' => 'nullable|integer|min:0',
        'bathrooms' => 'nullable|integer|min:0',
        'area' => 'nullable|numeric|min:0',
    ]);

    $property->update($validated);

    return redirect()
        ->route('properties.show', $property)
        ->with('success', 'Property updated successfully.');
}
    /**
     * Delete a property.
     */
 public function destroy(Property $property)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if ($property->user_id !== auth()->id()) {
        abort(403, 'You cannot delete this property.');
    }

    $property->delete();

    return redirect()
        ->route('properties.index')
        ->with('success', 'Property deleted successfully.');
}

}