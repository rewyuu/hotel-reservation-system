<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'price',
        'capacity',
        'is_available',
        'image'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}