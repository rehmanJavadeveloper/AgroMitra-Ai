<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiService
{
    public function generateAdvice($farm, $weather)
    {
        $prompt = "
        You are an agriculture expert.

        Crop: {$farm->crop_type}
        Stage: {$farm->crop_stage}

        Temperature: {$weather->temperature}°C
        Humidity: {$weather->humidity}%
        Wind Speed: {$weather->wind_speed} km/h
        Risk Level: {$weather->risk_level}

        Give simple farming precautions for Indian farmers.
        Keep answer short and easy.
        ";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'HTTP-Referer' => 'http://localhost',
            'X-Title' => 'AgroMitra AI',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [

            'model' => 'google/gemma-3-27b-it',

            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ]
            ],

        ]);

        return $response['choices'][0]['message']['content'] ?? 'No advice generated.';
    }
}