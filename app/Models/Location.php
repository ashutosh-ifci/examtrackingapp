<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name','address','latitude','longitude'
    ];

    protected $appends = ['clean_time'];

    public function getCleanTimeAttribute()
    {
        return $this->created_at->format('d-m-Y h:i A');
    }
}
