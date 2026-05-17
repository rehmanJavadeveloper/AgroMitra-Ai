<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;
use App\Services\WeatherService;
use App\Models\WeatherReport;
use App\Services\AiService;
use App\Models\AiAdvice;

class FarmController extends Controller
{
    public function index()
    {
        $farms = Farm::latest()->get();

        return view('farms.index', compact('farms'));
    }

    public function exportCSV()
    {
        $farms = Farm::where('user_id', auth()->id())->with('weatherReport', 'aiAdvice')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="farms_export_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($farms) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'Crop Type',
                'Crop Stage',
                'Farm Size (Acres)',
                'Village',
                'Latitude',
                'Longitude',
                'Temperature (°C)',
                'Humidity (%)',
                'Wind Speed (km/h)',
                'Risk Level',
                'AI Advice',
                'Created At'
            ]);

            // Data rows
            foreach ($farms as $farm) {
                fputcsv($file, [
                    $farm->crop_type,
                    $farm->crop_stage,
                    $farm->farm_size,
                    $farm->village,
                    $farm->latitude,
                    $farm->longitude,
                    $farm->weatherReport ? $farm->weatherReport->temperature : 'N/A',
                    $farm->weatherReport ? $farm->weatherReport->humidity : 'N/A',
                    $farm->weatherReport ? $farm->weatherReport->wind_speed : 'N/A',
                    $farm->weatherReport ? $farm->weatherReport->risk_level : 'N/A',
                    $farm->aiAdvice ? $farm->aiAdvice->advice_text : 'N/A',
                    $farm->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('farms.create');
    }

    public function store(Request $request, WeatherService $weatherService, AiService $aiService)
{
    $farm = Farm::create([
        'user_id' => auth()->id(),
        'crop_type' => $request->crop_type,
        'crop_stage' => $request->crop_stage,
        'farm_size' => $request->farm_size,
        'village' => $request->village,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);

    $weather = $weatherService->getWeather(
        $farm->latitude,
        $farm->longitude
    );

    // Temporary rain value for MVP demo
    $rain = 70;

    // Default risk
    $risk = 'LOW';

    // Risk Logic
    if ($rain > 70 && $farm->crop_stage == 'Near Harvest') {

        $risk = 'HIGH';

    }
    elseif ($rain > 40) {

        $risk = 'MEDIUM';

    }

    $weatherReport = WeatherReport::create([
    'farm_id' => $farm->id,
    'rain_probability' => $rain,
    'wind_speed' => $weather['wind']['speed'] ?? 0,
    'humidity' => $weather['main']['humidity'] ?? 0,
    'temperature' => $weather['main']['temp'] ?? 0,
    'risk_level' => $risk,
]);

$advice = $aiService->generateAdvice($farm, $weatherReport);

AiAdvice::create([
    'farm_id' => $farm->id,
    'advice_text' => $advice,
    'generated_at' => now(),
]);

    return redirect()->route('farms.index');
}

    public function show(Farm $farm)
    {
        return view('farms.show', compact('farm'));
    }

    public function edit(Farm $farm)
    {
        return view('farms.edit', compact('farm'));
    }

    public function update(Request $request, Farm $farm)
    {
        $farm->update($request->all());

        return redirect()->route('farms.index');
    }

    public function destroy(Farm $farm)
    {
        $farm->delete();

        return redirect()->route('farms.index');
    }
}
