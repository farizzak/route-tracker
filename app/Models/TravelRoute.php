<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_name',
        'total_distance_km',
        'locations',
        'segments',
    ];

    protected $casts = [
        'locations' => 'array',
        'segments' => 'array',
    ];
}
