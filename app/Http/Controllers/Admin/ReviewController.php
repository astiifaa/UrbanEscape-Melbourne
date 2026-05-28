<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    /**
     * Display all reviews
     */
    public function index()
    {
        $reviews = Review::with(['user', 'place'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Review::count(),
            'approved' => Review::where('is_approved', true)->count(),
            'pending' => Review::where('is_approved', false)->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    /**
     * Toggle review approval
     */
    public function toggleApproval(Review $review)
    {
        try {
            $review->update([
                'is_approved' => !$review->is_approved
            ]);

            $status = $review->is_approved ? 'approved' : 'unapproved';

            return back()->with('success', "Review {$status} successfully.");

        } catch (\Exception $e) {
            Log::error('Toggle approval failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update review status.');
        }
    }

    /**
     * Delete review
     */
    public function destroy(Review $review)
    {
        try {
            $review->delete();

            return back()->with('success', 'Review deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Review deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete review.');
        }
    }
}
