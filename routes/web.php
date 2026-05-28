<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\PlacePhotoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guest Only)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Public Routes (NO LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

// Home & Main Pages - FIX: Ganti dari 'home' ke 'index'
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/places', [PublicController::class, 'places'])->name('places');
Route::get('/place/{id}', [PublicController::class, 'placeDetail'])->name('place.detail');
Route::get('/search', [PublicController::class, 'search'])->name('search');

// Static Pages
Route::get('/about', function () {
    return view('portal.about');
})->name('about');

Route::get('/services', function () {
    return view('portal.service');
})->name('services');

// Contact - Login Required
Route::get('/contact', function () {
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please login to contact us.');
    }
    return view('portal.contact');
})->name('contact');

// Photo Gallery Routes - Public (tanpa login, siapa aja bisa lihat)
Route::get('/place/{place}/gallery', [PlacePhotoController::class, 'index'])->name('place.gallery');
Route::get('/place/{place}/photos', [PlacePhotoController::class, 'getPhotos'])->name('place.photos.get');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Review Routes - FIX: Uniform URL pattern
    Route::post('/place/{place}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/review/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/review/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Wishlist Routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{place}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::put('/wishlist/{wishlist}', [WishlistController::class, 'update'])->name('wishlist.update');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/wishlist/create-list', [WishlistController::class, 'createList'])->name('wishlist.createList');

    // Photo Upload & Delete Routes (authenticated users only)
    Route::post('/place/{place}/photos', [PlacePhotoController::class, 'store'])->name('place.photos.store');
    Route::delete('/photos/{photo}', [PlacePhotoController::class, 'destroy'])->name('place.photos.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected - Admin Only)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource Controllers
    Route::resource('places', PlaceController::class);
    Route::resource('users', UserController::class);

    // Reviews Management
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/toggle', [AdminReviewController::class, 'toggleApproval'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Photos Management (Admin can approve/delete user photos)
    Route::get('/photos', [PlacePhotoController::class, 'adminIndex'])->name('photos.index');
    Route::patch('/photos/{photo}/approve', [PlacePhotoController::class, 'approve'])->name('photos.approve');
    Route::delete('/photos/{photo}', [PlacePhotoController::class, 'destroy'])->name('photos.destroy');
});
