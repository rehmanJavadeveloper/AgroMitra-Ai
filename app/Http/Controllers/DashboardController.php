<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\AiAdvice;
use App\Services\WeatherService;

class DashboardController extends Controller
{
    public function index(WeatherService $weatherService)
    {
        $farm = Farm::where('user_id', auth()->id())->latest()->first();
        $allFarms = Farm::where('user_id', auth()->id())->get();

        // Farm Statistics
        $stats = [
            'total_farms' => $allFarms->count(),
            'crops_monitored' => $allFarms->pluck('crop_type')->unique()->count(),
            'high_risk_farms' => 0,
            'medium_risk_farms' => 0,
            'low_risk_farms' => 0,
        ];

        foreach ($allFarms as $f) {
            if ($f->weatherReport) {
                if ($f->weatherReport->risk_level === 'HIGH') {
                    $stats['high_risk_farms']++;
                } elseif ($f->weatherReport->risk_level === 'MEDIUM') {
                    $stats['medium_risk_farms']++;
                } elseif ($f->weatherReport->risk_level === 'LOW') {
                    $stats['low_risk_farms']++;
                }
            }
        }

        // Tips based on crop stage
        $tips = [];
        if ($farm) {
            $tips = $this->getTipsForCropStage($farm->crop_stage);
        }

        // Weather Forecast
        $forecast = [];
        if ($farm && $farm->latitude && $farm->longitude) {
            $forecastData = $weatherService->getForecast($farm->latitude, $farm->longitude);
            if (isset($forecastData['list'])) {
                // Get next 5 days forecast (one reading per day at noon)
                $forecast = collect($forecastData['list'])
                    ->filter(function($item) {
                        return strpos($item['dt_txt'], '12:00:00') !== false;
                    })
                    ->take(5)
                    ->map(function($item) {
                        return [
                            'date' => date('D', strtotime($item['dt_txt'])),
                            'temp' => round($item['main']['temp']),
                            'icon' => $item['weather'][0]['icon'] ?? '01d',
                            'description' => $item['weather'][0]['description'] ?? 'Clear',
                        ];
                    })
                    ->toArray();
            }
        }

        // Emergency Alerts
        $alerts = [];
        if ($farm && $farm->weatherReport) {
            $wr = $farm->weatherReport;

            // High wind alert
            if ($wr->wind_speed > 30) {
                $alerts[] = [
                    'type' => 'danger',
                    'icon' => '🌬️',
                    'message' => 'High wind alert! Wind speed exceeds 30 km/h. Secure crops and protect from damage.',
                ];
            }

            // Extreme temperature alert
            if ($wr->temperature > 40) {
                $alerts[] = [
                    'type' => 'danger',
                    'icon' => '🔥',
                    'message' => 'Extreme heat warning! Temperature above 40°C. Ensure proper irrigation and shade for crops.',
                ];
            } elseif ($wr->temperature < 5) {
                $alerts[] = [
                    'type' => 'warning',
                    'icon' => '❄️',
                    'message' => 'Cold warning! Temperature below 5°C. Protect sensitive crops from frost damage.',
                ];
            }

            // High humidity alert
            if ($wr->humidity > 85) {
                $alerts[] = [
                    'type' => 'warning',
                    'icon' => '💧',
                    'message' => 'High humidity alert! Risk of fungal diseases. Monitor crops closely.',
                ];
            }

            // High risk alert
            if ($wr->risk_level === 'HIGH') {
                $alerts[] = [
                    'type' => 'danger',
                    'icon' => '⚠️',
                    'message' => 'High risk detected! Take immediate action to protect your crops.',
                ];
            }
        }

        // Risk History
        $riskHistory = [];
        if ($allFarms->count() > 0) {
            $riskHistory = $allFarms
                ->map(function($f) {
                    return [
                        'crop' => $f->crop_type,
                        'village' => $f->village,
                        'risk' => $f->weatherReport ? $f->weatherReport->risk_level : 'NO DATA',
                        'date' => $f->created_at->format('M d'),
                    ];
                })
                ->take(10)
                ->toArray();
        }

        // Crop Calendar
        $cropCalendar = $this->getCropCalendar();

        // Government Schemes
        $govSchemes = $this->getGovernmentSchemes();

        // Market Prices
        $marketPrices = $this->getMarketPrices();

        // Seasonal Banner
        $seasonalBanner = $this->getSeasonalBanner();

        if ($farm && $farm->weatherReport) {
            $weatherReport = $farm->weatherReport;
            $weather = [
                'temp' => $weatherReport->temperature,
                'humidity' => $weatherReport->humidity,
                'wind_speed' => $weatherReport->wind_speed,
            ];
            $risk = $weatherReport->risk_level;
        } else {
            $weather = [
                'temp' => 0,
                'humidity' => 0,
                'wind_speed' => 0,
            ];
            $risk = 'NO DATA';
        }

        // Smart Notifications (must be after risk is defined)
        $notifications = $this->getSmartNotifications($farm, $risk);

        if ($farm && $farm->aiAdvice) {
            $aiAdvice = $farm->aiAdvice->advice_text;
        } else {
            $aiAdvice = 'No AI advice available yet. Add a farm to get personalized advice.';
        }

        return view('dashboard', compact(
            'farm',
            'weather',
            'risk',
            'aiAdvice',
            'stats',
            'tips',
            'forecast',
            'alerts',
            'riskHistory',
            'cropCalendar',
            'govSchemes',
            'marketPrices',
            'seasonalBanner',
            'notifications'
        ));
    }

    private function getTipsForCropStage($cropStage)
    {
        $tipsMap = [
            'Sowing' => [
                'Ensure proper seed treatment before sowing',
                'Maintain adequate soil moisture',
                'Use quality seeds for better germination',
                'Follow recommended sowing depth',
            ],
            'Germination' => [
                'Protect seedlings from birds and pests',
                'Maintain consistent moisture levels',
                'Avoid waterlogging',
                'Monitor for early disease signs',
            ],
            'Vegetative' => [
                'Apply balanced fertilizers',
                'Ensure proper irrigation',
                'Monitor for pest infestation',
                'Control weeds regularly',
            ],
            'Flowering' => [
                'Avoid irrigation during flowering',
                'Protect from strong winds',
                'Monitor for flower drop',
                'Apply potassium-rich fertilizers',
            ],
            'Fruiting' => [
                'Ensure adequate water supply',
                'Monitor for fruit borers',
                'Avoid excessive nitrogen',
                'Support plants if needed',
            ],
            'Near Harvest' => [
                'Stop irrigation 10-15 days before harvest',
                'Monitor weather for rain risk',
                'Prepare harvesting equipment',
                'Plan storage facilities',
            ],
            'Harvested' => [
                'Properly dry crops before storage',
                'Clean storage area thoroughly',
                'Monitor for moisture content',
                'Plan for next crop cycle',
            ],
        ];

        return $tipsMap[$cropStage] ?? ['Follow standard farming practices for your crop'];
    }

    private function getCropCalendar()
    {
        return [
            'Wheat' => [
                'sowing' => 'October - November',
                'harvest' => 'March - April',
                'duration' => '120-150 days',
                'season' => 'Rabi',
            ],
            'Rice' => [
                'sowing' => 'June - July',
                'harvest' => 'October - November',
                'duration' => '120-150 days',
                'season' => 'Kharif',
            ],
            'Cotton' => [
                'sowing' => 'April - May',
                'harvest' => 'December - January',
                'duration' => '180-200 days',
                'season' => 'Kharif',
            ],
            'Sugarcane' => [
                'sowing' => 'February - March',
                'harvest' => 'December - January',
                'duration' => '300-365 days',
                'season' => 'Perennial',
            ],
            'Maize' => [
                'sowing' => 'June - July',
                'harvest' => 'September - October',
                'duration' => '90-100 days',
                'season' => 'Kharif',
            ],
            'Soybean' => [
                'sowing' => 'June - July',
                'harvest' => 'October - November',
                'duration' => '90-100 days',
                'season' => 'Kharif',
            ],
            'Groundnut' => [
                'sowing' => 'June - July',
                'harvest' => 'October - November',
                'duration' => '110-120 days',
                'season' => 'Kharif',
            ],
            'Mustard' => [
                'sowing' => 'October - November',
                'harvest' => 'February - March',
                'duration' => '110-120 days',
                'season' => 'Rabi',
            ],
            'Potato' => [
                'sowing' => 'October - November',
                'harvest' => 'December - January',
                'duration' => '90-100 days',
                'season' => 'Rabi',
            ],
            'Tomato' => [
                'sowing' => 'June - July',
                'harvest' => 'September - October',
                'duration' => '90-120 days',
                'season' => 'Kharif',
            ],
            'Onion' => [
                'sowing' => 'October - November',
                'harvest' => 'January - February',
                'duration' => '120-150 days',
                'season' => 'Rabi',
            ],
        ];
    }

    private function getGovernmentSchemes()
    {
        return [
            [
                'name' => 'PM-KISAN',
                'description' => 'Direct income support of ₹6,000 per year to farmers',
                'benefit' => '₹6,000/year in 3 installments',
                'eligibility' => 'Small and marginal farmers',
            ],
            [
                'name' => 'PM Fasal Bima Yojana',
                'description' => 'Crop insurance scheme against natural calamities',
                'benefit' => 'Low premium, comprehensive coverage',
                'eligibility' => 'All farmers with insurable crops',
            ],
            [
                'name' => 'Soil Health Card',
                'description' => 'Soil testing and nutrient recommendations',
                'benefit' => 'Free soil testing every 3 years',
                'eligibility' => 'All farmers',
            ],
            [
                'name' => 'Kisan Credit Card (KCC)',
                'description' => 'Credit facility for agricultural needs',
                'benefit' => 'Up to ₹3 lakh at low interest',
                'eligibility' => 'All farmers',
            ],
        ];
    }

    private function getMarketPrices()
    {
        return [
            'Wheat' => ['price' => '₹2,125', 'unit' => 'per quintal', 'trend' => 'up'],
            'Rice' => ['price' => '₹1,940', 'unit' => 'per quintal', 'trend' => 'stable'],
            'Cotton' => ['price' => '₹6,320', 'unit' => 'per quintal', 'trend' => 'up'],
            'Sugarcane' => ['price' => '₹290', 'unit' => 'per quintal', 'trend' => 'stable'],
            'Maize' => ['price' => '₹1,850', 'unit' => 'per quintal', 'trend' => 'down'],
            'Soybean' => ['price' => '₹4,200', 'unit' => 'per quintal', 'trend' => 'up'],
            'Groundnut' => ['price' => '₹5,800', 'unit' => 'per quintal', 'trend' => 'stable'],
            'Mustard' => ['price' => '₹5,450', 'unit' => 'per quintal', 'trend' => 'up'],
            'Potato' => ['price' => '₹1,200', 'unit' => 'per quintal', 'trend' => 'down'],
            'Tomato' => ['price' => '₹2,500', 'unit' => 'per quintal', 'trend' => 'up'],
            'Onion' => ['price' => '₹1,800', 'unit' => 'per quintal', 'trend' => 'stable'],
        ];
    }

    private function getSeasonalBanner()
    {
        $month = date('n');

        if ($month >= 6 && $month <= 9) {
            return [
                'season' => 'Kharif',
                'message' => 'Kharif Season - Time for Rice, Cotton, Maize!',
                'color' => 'bg-green-600',
                'icon' => '🌧️',
            ];
        } elseif ($month >= 10 || $month <= 2) {
            return [
                'season' => 'Rabi',
                'message' => 'Rabi Season - Time for Wheat, Mustard, Potato!',
                'color' => 'bg-yellow-600',
                'icon' => '🌾',
            ];
        } else {
            return [
                'season' => 'Zaid',
                'message' => 'Zaid Season - Time for vegetables and short-duration crops!',
                'color' => 'bg-blue-600',
                'icon' => '🌱',
            ];
        }
    }

    private function getSmartNotifications($farm, $risk)
    {
        $notifications = [];

        if ($farm) {
            // Irrigation reminder based on crop stage
            if (in_array($farm->crop_stage, ['Sowing', 'Germination', 'Vegetative'])) {
                $notifications[] = [
                    'type' => 'info',
                    'icon' => '💧',
                    'message' => 'Remember to irrigate your ' . $farm->crop_type . ' regularly during ' . $farm->crop_stage . ' stage.',
                ];
            }

            // Harvest reminder
            if ($farm->crop_stage === 'Near Harvest') {
                $notifications[] = [
                    'type' => 'warning',
                    'icon' => '🌾',
                    'message' => 'Harvest time approaching! Prepare storage and check weather forecast.',
                ];
            }

            // Risk-based notification
            if ($risk === 'HIGH') {
                $notifications[] = [
                    'type' => 'danger',
                    'icon' => '⚠️',
                    'message' => 'High risk detected! Take immediate action to protect your crops.',
                ];
            }
        }

        // General farming tips
        $notifications[] = [
            'type' => 'success',
            'icon' => '📢',
            'message' => 'Check government schemes for financial assistance on your crops.',
        ];

        return $notifications;
    }
}
