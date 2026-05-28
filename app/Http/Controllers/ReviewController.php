<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Place;
use App\Models\PlacePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request, Place $place)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB max per photo
        ]);

        $userId = Auth::id(); // FIX: Assign to variable first

        // Check if user already reviewed
        $existingReview = $place->reviews()
                               ->where('user_id', $userId)
                               ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this place.');
        }

        // Create review
        $hasPhotos = $request->hasFile('photos');

        $review = Review::create([
            'place_id' => $place->id,
            'user_id' => $userId, // FIX: Use variable
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true,
            'has_photos' => $hasPhotos
        ]);

        // Upload photos if any
        if ($hasPhotos) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('place-photos', 'public');

                PlacePhoto::create([
                    'place_id' => $place->id,
                    'user_id' => $userId, // FIX: Use variable
                    'review_id' => $review->id,
                    'image_path' => $path,
                    'is_approved' => true, // Auto approve photos from approved reviews
                    'order' => $index
                ]);
            }
        }

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }

    /**
     * Update existing review
     */
    public function update(Request $request, Review $review)
    {
        try {
            $userId = Auth::id();

            // Check ownership
            if ($review->user_id !== $userId) {
                return back()->with('error', 'You can only edit your own reviews.');
            }

            // Validate
            $validated = $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'required|string|min:10|max:1000',
            ]);

            // Update review
            $review->update([
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ]);

            return back()->with('success', 'Your review has been updated!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Review update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update review.');
        }
    }

    /**
     * Delete review
     */
    public function destroy(Review $review)
    {
        try {
            $userId = Auth::id();

            // Check ownership
            if ($review->user_id !== $userId) {
                return back()->with('error', 'You can only delete your own reviews.');
            }

            // Delete associated photos first
            if ($review->has_photos) {
                $photos = $review->photos;
                foreach ($photos as $photo) {
                    // Delete file from storage
                    if (Storage::disk('public')->exists($photo->image_path)) {
                        Storage::disk('public')->delete($photo->image_path);
                    }
                    $photo->delete();
                }
            }

            // Delete review
            $review->delete();

            return back()->with('success', 'Your review has been deleted.');

        } catch (\Exception $e) {
            Log::error('Review deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete review.');
        }
    }
}
