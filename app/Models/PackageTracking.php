<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageTracking extends Model
{
    public $fillable = [
        'package_id',
        'location_id',
        'status_id',
        'latitude',
        'longitude',
    ];
}
