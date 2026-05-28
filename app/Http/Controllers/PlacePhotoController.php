<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\PlacePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PlacePhotoController extends Controller
{
    // Show all photos for a place
    public function index($placeId)
    {
        try {
            $place = Place::with(['approvedPhotos', 'adminPhotos', 'userPhotos'])
                         ->findOrFail($placeId);

            return view('portal.gallery.index', compact('place'));
        } catch (\Exception $e) {
            Log::error('Gallery error: ' . $e->getMessage());
            return redirect()->route('place.detail', $placeId)
                           ->with('error', 'Unable to load gallery');
        }
    }

    // Upload photo (for authenticated users)
    public function store(Request $request, $placeId)
    {
        try {
            $request->validate([
                'photos' => 'required|array|max:5',
                'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
                'caption' => 'nullable|string|max:255'
            ]);

            $place = Place::findOrFail($placeId);
            $uploadedPhotos = [];

            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('place-photos', 'public');

                $placePhoto = PlacePhoto::create([
                    'place_id' => $place->id,
                    'user_id' => Auth::id(),
                    'image_path' => $path,
                    'caption' => $request->caption ?? null,
                    'is_approved' => false, // User photos need admin approval
                    'order' => $index
                ]);

                $uploadedPhotos[] = $placePhoto;
            }

            return response()->json([
                'success' => true,
                'message' => 'Photos uploaded successfully and waiting for approval',
                'count' => count($uploadedPhotos)
            ]);
        } catch (\Exception $e) {
            Log::error('Photo upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload photos: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete photo (only photo owner or admin)
    public function destroy($photoId)
    {
        try {
            $photo = PlacePhoto::findOrFail($photoId);

            // Check permission
            if (Auth::id() !== $photo->user_id && Auth::user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Delete file from storage
            if (Storage::disk('public')->exists($photo->image_path)) {
                Storage::disk('public')->delete($photo->image_path);
            }

            $photo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Photo deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Photo delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete photo'
            ], 500);
        }
    }

    // Get photos for lightbox (API endpoint)
    public function getPhotos($placeId)
    {
        try {
            $photos = PlacePhoto::where('place_id', $placeId)
                               ->where('is_approved', true)
                               ->orderBy('is_primary', 'desc')
                               ->orderBy('order', 'asc')
                               ->orderBy('created_at', 'desc')
                               ->with('user')
                               ->get()
                               ->map(function($photo) {
                                   return [
                                       'id' => $photo->id,
                                       'url' => $photo->image_url,
                                       'caption' => $photo->caption,
                                       'uploader' => $photo->user ? $photo->user->name : 'Admin',
                                       'uploaded_at' => $photo->created_at->diffForHumans()
                                   ];
                               });

            return response()->json([
                'success' => true,
                'photos' => $photos
            ]);
        } catch (\Exception $e) {
            Log::error('Get photos error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load photos',
                'photos' => []
            ], 500);
        }
    }

    // Admin: List all pending photos
    public function adminIndex()
    {
        try {
            $pendingPhotos = PlacePhoto::where('is_approved', false)
                                       ->with(['place', 'user'])
                                       ->latest()
                                       ->paginate(20);

            return view('admin.photos.index', compact('pendingPhotos'));
        } catch (\Exception $e) {
            Log::error('Admin photos index error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')
                           ->with('error', 'Unable to load pending photos');
        }
    }

    // Admin: Approve photo
    public function approve($photoId)
    {
        try {
            $photo = PlacePhoto::findOrFail($photoId);
            $photo->update(['is_approved' => true]);

            return redirect()->back()->with('success', 'Photo approved successfully');
        } catch (\Exception $e) {
            Log::error('Photo approve error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to approve photo');
        }
    }
}
