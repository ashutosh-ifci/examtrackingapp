<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteWaypoint extends Model
{
    protected $fillable = [
        'route_id','location_id','sequence_order','estimated_arrival_time'
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
