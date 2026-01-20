<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'device_id',
        'trip_id',
        'begin',
        'end',
        'distance',
        'duration',
        'avg_speed',
        'max_speed',
        'route_coordinates',
        'flespi_data',
    ];

    protected $casts = [
        'begin' => 'datetime',
        'end' => 'datetime',
        'route_coordinates' => 'array',
        'flespi_data' => 'array',
        'distance' => 'decimal:2',
        'avg_speed' => 'decimal:2',
        'max_speed' => 'decimal:2',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
