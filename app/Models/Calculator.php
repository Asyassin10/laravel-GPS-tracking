<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calculator extends Model
{
    protected $fillable = [
        'calculator_id',
        'name',
        'description',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public static function getDefault()
    {
        return self::where('is_default', true)->first();
    }
}
