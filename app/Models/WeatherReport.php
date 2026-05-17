<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherReport extends Model
{
    protected $fillable = [
    'farm_id',
    'rain_probability',
    'wind_speed',
    'humidity',
    'temperature',
    'risk_level',
];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}