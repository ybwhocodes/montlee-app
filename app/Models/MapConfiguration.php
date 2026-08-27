<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapConfiguration extends Model
{
    protected $fillable = [
        'center_latitude',
        'center_longitude',
        'default_zoom',
    ];

    protected $casts = [
        'center_latitude' => 'decimal:8',
        'center_longitude' => 'decimal:8',
        'default_zoom' => 'integer',
    ];
}
