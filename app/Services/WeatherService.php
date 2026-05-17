<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeather($lat, $lon)
    {
        $response = Http::get(
            'https://api.openweathermap.org/data/2.5/weather',
            [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => env('OPENWEATHER_API_KEY'),
                'units' => 'metric',
            ]
        );

        return $response->json();
    }

    public function getForecast($lat, $lon)
    {
        $response = Http::get(
            'https://api.openweathermap.org/data/2.5/forecast',
            [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => env('OPENWEATHER_API_KEY'),
                'units' => 'metric',
            ]
        );

        return $response->json();
    }
}
