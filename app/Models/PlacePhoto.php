<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacePhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'place_id',
        'user_id',
        'review_id',
        'image_path',
        'caption',
        'is_approved',
        'is_primary',
        'order'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_primary' => 'boolean'
    ];

    // Relasi ke Place
    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    // Relasi ke User (uploader)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Review
    public function review()
    {
        return $this->belongsTo(Review::class);
    }

    // Scope untuk approved photos only
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    // Scope untuk ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('is_primary', 'desc')
                     ->orderBy('order', 'asc')
                     ->orderBy('created_at', 'desc');
    }

    // Get full image URL
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
