<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total places
        $totalPlaces = Place::count();

        // Hitung per kategori
        $tourismCount = Place::where('category', 'tourism')->count();
        $culinaryCount = Place::where('category', 'culinary')->count();
        $shoppingCount = Place::where('category', 'shopping')->count();

        // Ambil 5 places terbaru
        $recentPlaces = Place::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPlaces',
            'tourismCount',
            'culinaryCount',
            'shoppingCount',
            'recentPlaces'
        ));
    }
}
