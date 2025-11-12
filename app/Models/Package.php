<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $fillable = [
        'tracking_number','route_id','status_id','qr_code'
    ];

    public function status()
    {
        return $this->belongsTo(PackageStatus::class, 'status_id','id');
    }


}
