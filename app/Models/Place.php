<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'location',
        'description',
        'image',
        'price',
        'contact',
        'address'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper methods
    public function averageRating()
    {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }

    public function totalReviews()
    {
        return $this->reviews()->where('is_approved', true)->count();
    }

    // Tambahkan method ini di dalam class Place
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlists')
                    ->withTimestamps()
                    ->withPivot('list_name', 'notes');
    }

    // Helper method untuk total wishlist
    public function totalWishlists()
    {
        return $this->wishlists()->count();
    }

    // ========== PHOTO GALLERY METHODS - TAMBAHKAN INI ==========

    // ========== PHOTO GALLERY METHODS ==========

    // Relasi ke photos
    public function photos()
    {
        return $this->hasMany(PlacePhoto::class)->orderBy('is_primary', 'desc')->orderBy('order', 'asc');
    }

    // Get approved photos only
    public function approvedPhotos()
    {
        return $this->hasMany(PlacePhoto::class)
                    ->where('is_approved', true)
                    ->orderBy('is_primary', 'desc')
                    ->orderBy('order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    // Get primary photo (main photo)
    public function primaryPhoto()
    {
        return $this->hasOne(PlacePhoto::class)
                    ->where('is_primary', true)
                    ->where('is_approved', true);
    }

    // Get admin uploaded photos
    public function adminPhotos()
    {
        return $this->hasMany(PlacePhoto::class)
                    ->whereNull('user_id')
                    ->where('is_approved', true)
                    ->orderBy('order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    // Get user submitted photos (from reviews)
    public function userPhotos()
    {
        return $this->hasMany(PlacePhoto::class)
                    ->whereNotNull('user_id')
                    ->where('is_approved', true)
                    ->orderBy('created_at', 'desc');
    }

    // Count total approved photos
    public function totalPhotos()
    {
        return $this->photos()->where('is_approved', true)->count();
    }

    // Get main display image
    public function getMainImageAttribute()
    {
        $primaryPhoto = $this->primaryPhoto;
        if ($primaryPhoto) {
            return $primaryPhoto->image_url;
        }

        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        return asset('img/package-1.jpg');
    }
}
