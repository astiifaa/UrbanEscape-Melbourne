<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'place_id',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    // ========== PHOTO METHODS - TAMBAHKAN INI ==========

    // Relasi ke photos
    public function photos()
    {
        return $this->hasMany(PlacePhoto::class);
    }

    // Get approved photos only
    public function approvedPhotos()
    {
        return $this->hasMany(PlacePhoto::class)->approved();
    }

    // Check if review has photos
    public function hasPhotos()
    {
        return $this->has_photos && $this->photos()->approved()->count() > 0;
    }

    // Count approved photos
    public function photoCount()
    {
        return $this->photos()->approved()->count();
    }
}
