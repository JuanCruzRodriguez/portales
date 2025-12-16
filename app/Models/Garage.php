<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Garage extends Model
{
    protected $table = "garages";

    protected $fillable = [
        'title',
        'description',
        'address',
        'phone',
        'open_time',
        'close_time',
        'capacity',
        'available_spots',
        'price_hour',
        'latitude',
        'longitude',
        'img',
        'img_description',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'garage_user', 'garage_id', 'user_id')
                    ->withPivot('start_date', 'end_date')
                    ->withTimestamps();
    }
}
