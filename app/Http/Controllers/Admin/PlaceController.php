<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PlaceController extends Controller
{
    /**
     * Display a listing of places
     */
    public function index()
    {
        try {
            $places = Place::latest()->paginate(10);
            return view('admin.places.index', compact('places'));
        } catch (\Exception $e) {
            Log::error('Error loading places: ' . $e->getMessage());
            return back()->with('error', 'Failed to load places.');
        }
    }

    /**
     * Show the form for creating a new place
     */
    public function create()
    {
        return view('admin.places.create');
    }

    /**
     * Store a newly created place
     */
    public function store(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|in:tourism,culinary,shopping',
                'location' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'nullable|numeric|min:0',
                'contact' => 'nullable|string|max:255',
                'address' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('places', $imageName, 'public');
                $validated['image'] = $imagePath;
            }

            // Create place
            Place::create($validated);

            return redirect()
                ->route('admin.places.index')
                ->with('success', 'Place created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error creating place: ' . $e->getMessage());
            return back()
                ->with('error', 'Failed to create place. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified place
     */
    public function show(Place $place)
    {
        return view('admin.places.show', compact('place'));
    }

    /**
     * Show the form for editing the specified place
     */
    public function edit(Place $place)
    {
        return view('admin.places.edit', compact('place'));
    }

    /**
     * Update the specified place
     */
    public function update(Request $request, Place $place)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|in:tourism,culinary,shopping',
                'location' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'nullable|numeric|min:0',
                'contact' => 'nullable|string|max:255',
                'address' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($place->image && Storage::disk('public')->exists($place->image)) {
                    Storage::disk('public')->delete($place->image);
                }

                // Upload new image
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('places', $imageName, 'public');
                $validated['image'] = $imagePath;
            }

            // Update place
            $place->update($validated);

            return redirect()
                ->route('admin.places.index')
                ->with('success', 'Place updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error updating place: ' . $e->getMessage());
            return back()
                ->with('error', 'Failed to update place. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified place
     */
    public function destroy(Place $place)
    {
        try {
            // Delete image if exists
            if ($place->image && Storage::disk('public')->exists($place->image)) {
                Storage::disk('public')->delete($place->image);
            }

            // Delete place
            $place->delete();

            return redirect()
                ->route('admin.places.index')
                ->with('success', 'Place deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Error deleting place: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete place.');
        }
    }
}
