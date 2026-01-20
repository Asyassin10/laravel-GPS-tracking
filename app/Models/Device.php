<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'device_id',
        'name',
        'ident',
        'calculator_id',
    ];

    public function calculator()
    {
        return $this->belongsTo(Calculator::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
