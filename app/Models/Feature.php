<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'user_id', 'name', 'description', 'type',
        'latitude', 'longitude', 'coordinates', 'photo',
    ];

    protected $casts = [
        'coordinates' => 'array',
        'latitude'    => 'float',
        'longitude'   => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute(): ?float
    {
        if ($this->reviews->isEmpty()) return null;
        return round($this->reviews->avg('rating'), 1);
    }

    // Kembalikan koordinat dalam format yang digunakan Leaflet
    public function getLeafletCoords(): array
    {
        if ($this->type === 'point') {
            return ['lat' => $this->latitude, 'lng' => $this->longitude];
        }
        return $this->coordinates ?? [];
    }
}
