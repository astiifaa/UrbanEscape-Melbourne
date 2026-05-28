<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan halaman wishlist user
    public function index()
    {
        $user = Auth::user();

        // Group wishlist by list_name
        $wishlists = Wishlist::where('user_id', $user->id)
                             ->with('place')
                             ->latest()
                             ->get()
                             ->groupBy('list_name');

        $totalWishlists = Wishlist::where('user_id', $user->id)->count();

        // Get unique list names
        $listNames = Wishlist::where('user_id', $user->id)
                             ->select('list_name')
                             ->distinct()
                             ->pluck('list_name');

        return view('portal.wishlist.index', compact('wishlists', 'totalWishlists', 'listNames'));
    }

    // Toggle wishlist (add/remove)
    public function toggle(Request $request, $placeId)
    {
        $user = Auth::user();
        $place = Place::findOrFail($placeId);

        $wishlist = Wishlist::where('user_id', $user->id)
                           ->where('place_id', $placeId)
                           ->first();

        if ($wishlist) {
            // Remove from wishlist
            $wishlist->delete();
            return response()->json([
                'success' => true,
                'wishlisted' => false,
                'message' => 'Removed from wishlist',
                'total' => $place->totalWishlists()
            ]);
        } else {
            // Add to wishlist
            $listName = $request->input('list_name', 'default');

            Wishlist::create([
                'user_id' => $user->id,
                'place_id' => $placeId,
                'list_name' => $listName,
                'notes' => $request->input('notes')
            ]);

            return response()->json([
                'success' => true,
                'wishlisted' => true,
                'message' => 'Added to wishlist',
                'total' => $place->totalWishlists()
            ]);
        }
    }

    // Update list name atau notes
    public function update(Request $request, $wishlistId)
    {
        $wishlist = Wishlist::where('id', $wishlistId)
                           ->where('user_id', Auth::id())
                           ->firstOrFail();

        $wishlist->update([
            'list_name' => $request->input('list_name', $wishlist->list_name),
            'notes' => $request->input('notes')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wishlist updated successfully'
        ]);
    }

    // Delete wishlist item
    public function destroy($wishlistId)
    {
        $wishlist = Wishlist::where('id', $wishlistId)
                           ->where('user_id', Auth::id())
                           ->firstOrFail();

        $wishlist->delete();

        return redirect()->back()->with('success', 'Place removed from wishlist');
    }

    // Create new list
    public function createList(Request $request)
    {
        $request->validate([
            'list_name' => 'required|string|max:255'
        ]);

        return response()->json([
            'success' => true,
            'list_name' => $request->list_name,
            'message' => 'List created successfully'
        ]);
    }
}
