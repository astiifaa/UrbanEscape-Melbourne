<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is regular user
     */
    public function isUser()
    {
        return $this->role === 'user';
    }

    // Relationships
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Tambahkan method ini di dalam class User
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistPlaces()
    {
        return $this->belongsToMany(Place::class, 'wishlists')
                    ->withTimestamps()
                    ->withPivot('list_name', 'notes');
    }

    // Helper method untuk cek apakah place sudah di-wishlist
    public function hasWishlisted($placeId)
    {
        return $this->wishlists()->where('place_id', $placeId)->exists();
    }
}
