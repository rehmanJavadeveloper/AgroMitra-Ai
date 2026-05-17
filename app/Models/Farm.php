<?php

namespace App\Models;
use App\Models\WeatherReport;
use App\Models\AiAdvice;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    protected $fillable = [
        'user_id',
        'crop_type',
        'crop_stage',
        'farm_size',
        'village',
        'latitude',
        'longitude',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function weatherReports()
    {
        return $this->hasMany(WeatherReport::class);
    }

    public function aiAdvices()
    {
        return $this->hasMany(AiAdvice::class);
    }


    public function weatherReport()
{
    return $this->hasOne(WeatherReport::class);
}

public function aiAdvice()
{
    return $this->hasOne(AiAdvice::class);
}
}