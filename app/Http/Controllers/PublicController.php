<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Home page
    public function index()
    {
        // Get featured places with photo relations
        $featuredPlaces = Place::with(['reviews', 'primaryPhoto', 'approvedPhotos'])
            ->withCount('reviews')
            ->latest()
            ->take(6)
            ->get();

        // Statistics
        $stats = [
            'total' => Place::count(),
            'tourism' => Place::where('category', 'tourism')->count(),
            'culinary' => Place::where('category', 'culinary')->count(),
            'shopping' => Place::where('category', 'shopping')->count(),
        ];

        return view('portal.home', compact('featuredPlaces', 'stats'));
    }

    // Places listing page
    public function places(Request $request)
    {
        $query = Place::with(['reviews', 'primaryPhoto', 'approvedPhotos'])
            ->withCount('reviews');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'rating':
                $query->leftJoin('reviews', 'places.id', '=', 'reviews.place_id')
                    ->selectRaw('places.*, AVG(reviews.rating) as avg_rating')
                    ->groupBy('places.id')
                    ->orderByDesc('avg_rating');
                break;
            case 'popular':
                $query->withCount('wishlists')
                    ->orderByDesc('wishlists_count');
                break;
            case 'photos':
                $query->withCount(['photos as approved_photos_count' => function ($q) {
                    $q->where('is_approved', true);
                }])->orderByDesc('approved_photos_count');
                break;
            default: // newest
                $query->latest();
                break;
        }

        $places = $query->paginate(12);

        return view('portal.places.index', compact('places'));
    }

    // Place detail page
    public function placeDetail($id)
    {
        $place = Place::with([
            'reviews' => function ($query) {
                $query->where('is_approved', true)
                    ->with(['user', 'approvedPhotos'])
                    ->latest();
            },
            'primaryPhoto',
            'approvedPhotos'
        ])->findOrFail($id);

        // Get related places (same category)
        $relatedPlaces = Place::where('category', $place->category)
            ->where('id', '!=', $place->id)
            ->with('primaryPhoto')
            ->limit(3)
            ->get();

        return view('portal.place-detail', compact('place', 'relatedPlaces'));
    }

    // About page
    public function about()
    {
        return view('portal.about');
    }

    // Services page
    public function services()
    {
        return view('portal.services');
    }

    // Contact page
    public function contact()
    {
        return view('portal.contact');
    }
}
