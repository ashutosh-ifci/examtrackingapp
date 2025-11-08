<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    public $fillable = [
        'name', 'source_location_id', 'destination_location_id'
    ];

    public $appends = ['clean_time'];

    public function sourceLocation()
    {
        return $this->belongsTo(Location::class, 'source_location_id', 'id');
    }

    public function destinationLocation()
    {
        return $this->belongsTo(Location::class, 'destination_location_id', 'id');
    }

    public function getCleanTimeAttribute()
    {
        return $this->created_at->format('d-m-Y h:i A');
    }

    public function waypoints()
    {
        return $this->hasMany(RouteWaypoint::class)->orderBy('sequence_order');
    }
}
