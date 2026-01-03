<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'type',
        'price_per_day',
        'transmission',
        'seats',
        'available',
        'description',
        'image',
        'latitude',
        'longitude',
    ];

    // Réservations liées au véhicule
    public function reservations()
    {
        return $this->hasMany(\App\Models\Reservation::class);
    }

    // Favoris liés à ce véhicule
    public function favorites()
    {
        return $this->hasMany(\App\Models\Favorite::class);
    }
}
