@extends('layouts.master')

@section('content')

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-500/30 rounded-xl flex items-center justify-center text-2xl">
                🏡
            </div>
            <span class="text-emerald-200 text-sm">Total</span>
        </div>
        <div class="text-4xl font-bold text-white mb-1">{{ $stats['total_farms'] ?? 0 }}</div>
        <div class="text-emerald-200 text-sm">Farms</div>
    </div>

    <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-500/30 rounded-xl flex items-center justify-center text-2xl">
                🌾
            </div>
            <span class="text-blue-200 text-sm">Active</span>
        </div>
        <div class="text-4xl font-bold text-white mb-1">{{ $stats['crops_monitored'] ?? 0 }}</div>
        <div class="text-blue-200 text-sm">Crops</div>
    </div>

    <div class="bg-gradient-to-br from-red-600 to-red-800 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-red-500/30 rounded-xl flex items-center justify-center text-2xl">
                ⚠️
            </div>
            <span class="text-red-200 text-sm">High Risk</span>
        </div>
        <div class="text-4xl font-bold text-white mb-1">{{ $stats['high_risk_farms'] ?? 0 }}</div>
        <div class="text-red-200 text-sm">Farms</div>
    </div>

    <div class="bg-gradient-to-br from-amber-600 to-amber-800 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-500/30 rounded-xl flex items-center justify-center text-2xl">
                📊
            </div>
            <span class="text-amber-200 text-sm">Medium</span>
        </div>
        <div class="text-4xl font-bold text-white mb-1">{{ $stats['medium_risk_farms'] ?? 0 }}</div>
        <div class="text-amber-200 text-sm">Risk</div>
    </div>

</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Left Column - Weather & Crop Info -->
    <div class="space-y-6">

        <!-- Weather Card -->
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">🌤️ Current Weather</h3>
                @if($farm && $farm->weatherReport)
                    @php
                        $riskBadgeColor = match($risk) {
                            'LOW' => 'bg-emerald-500',
                            'MEDIUM' => 'bg-amber-500',
                            'HIGH' => 'bg-red-500',
                            default => 'bg-slate-500'
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full {{ $riskBadgeColor }} text-white text-xs font-bold">{{ $risk }}</span>
                @endif
            </div>

            @if($farm && $farm->weatherReport)
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $weather['temp'] }}°C</div>
                        <div class="text-slate-400 text-sm">Temperature</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $weather['humidity'] }}%</div>
                        <div class="text-slate-400 text-sm">Humidity</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $weather['wind_speed'] }}</div>
                        <div class="text-slate-400 text-sm">Wind km/h</div>
                    </div>
                </div>
            @else
                <p class="text-slate-400 text-center py-4">No weather data available</p>
            @endif
        </div>

        <!-- Crop Info Card -->
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <h3 class="text-lg font-bold text-white mb-4">🌾 Crop Information</h3>

            @if($farm)
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-slate-700">
                        <span class="text-slate-400">Crop Type</span>
                        <span class="text-white font-medium">{{ $farm->crop_type }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-700">
                        <span class="text-slate-400">Stage</span>
                        <span class="text-white font-medium">{{ $farm->crop_stage }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-700">
                        <span class="text-slate-400">Village</span>
                        <span class="text-white font-medium">{{ $farm->village }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-400">Farm Size</span>
                        <span class="text-white font-medium">{{ $farm->farm_size }} acres</span>
                    </div>
                </div>
            @else
                <p class="text-slate-400 text-center py-4">No farm data available</p>
            @endif
        </div>

    </div>

    <!-- Middle Column - AI Advice & Forecast -->
    <div class="space-y-6">

        <!-- AI Advice Card -->
        <div class="bg-gradient-to-br from-violet-600 to-purple-800 rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">🤖 AI Advice</h3>
                <span class="px-3 py-1 rounded-full bg-violet-500 text-white text-xs font-bold">AI</span>
            </div>

            <p class="text-white/90 text-sm leading-relaxed mb-4">
                {!! nl2br(e($aiAdvice)) !!}
            </p>

            @if($farm && $farm->aiAdvice)
                <div class="flex gap-2 flex-wrap">
                    <button onclick="shareOnWhatsApp()" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-sm py-2 px-3 rounded-xl transition-all">
                        📱 WhatsApp
                    </button>
                    <button onclick="shareOnFacebook()" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-sm py-2 px-3 rounded-xl transition-all">
                        📘 Facebook
                    </button>
                    <button onclick="shareOnTwitter()" class="flex-1 bg-sky-500 hover:bg-sky-600 text-white text-sm py-2 px-3 rounded-xl transition-all">
                        🐦 Twitter
                    </button>
                </div>
            @endif
        </div>

        <!-- Weather Forecast -->
        @if($forecast && count($forecast) > 0)
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <h3 class="text-lg font-bold text-white mb-4">📅 5-Day Forecast</h3>

            <div class="grid grid-cols-5 gap-2">

                @foreach($forecast as $day)
                    <div class="bg-slate-700/50 rounded-xl p-3 text-center hover:bg-slate-700 transition-all">

                        <div class="font-bold text-white text-sm mb-2">{{ $day['date'] }}</div>

                        <img src="https://openweathermap.org/img/wn/{{ $day['icon'] }}@2x.png" alt="{{ $day['description'] }}" class="w-10 h-10 mx-auto mb-2">

                        <div class="text-xl font-bold text-emerald-400">{{ $day['temp'] }}°</div>

                    </div>
                @endforeach

            </div>

        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex gap-3 flex-wrap">
            <a href="{{ route('farms.create') }}" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl text-center transition-all shadow-lg">
                ➕ Add Farm
            </a>
            <a href="{{ route('farms.index') }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl text-center transition-all shadow-lg">
                📊 All Farms
            </a>
        </div>

    </div>

    <!-- Right Column - Market & Calendar -->
    <div class="space-y-6">

        <!-- Market Prices -->
        @if($farm && isset($marketPrices[$farm->crop_type]))
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <h3 class="text-lg font-bold text-white mb-4">💰 Market Prices</h3>

            <div class="bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-xl p-4 border border-amber-500/30">

                <div class="flex justify-between items-center mb-2">

                    <div>

                        <div class="text-slate-400 text-xs">Current Price</div>

                        <div class="text-3xl font-bold text-amber-400">{{ $marketPrices[$farm->crop_type]['price'] }}</div>

                    </div>

                    <div class="text-right">

                        @php
                            $trendIcon = match($marketPrices[$farm->crop_type]['trend']) {
                                'up' => '📈',
                                'down' => '📉',
                                'stable' => '➡️',
                                default => '➡️'
                            };
                            $trendColor = match($marketPrices[$farm->crop_type]['trend']) {
                                'up' => 'text-emerald-400',
                                'down' => 'text-red-400',
                                'stable' => 'text-slate-400',
                                default => 'text-slate-400'
                            };
                        @endphp

                        <div class="text-3xl {{ $trendColor }}">{{ $trendIcon }}</div>

                    </div>

                </div>

            </div>

        </div>
        @endif

        <!-- Crop Calendar -->
        @if($farm && isset($cropCalendar[$farm->crop_type]))
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <h3 class="text-lg font-bold text-white mb-4">📅 Crop Calendar</h3>

            <div class="grid grid-cols-2 gap-3">

                <div class="bg-slate-700/50 rounded-xl p-3">

                    <div class="text-slate-400 text-xs mb-1">Sowing</div>

                    <div class="font-bold text-emerald-400 text-sm">{{ $cropCalendar[$farm->crop_type]['sowing'] }}</div>

                </div>

                <div class="bg-slate-700/50 rounded-xl p-3">

                    <div class="text-slate-400 text-xs mb-1">Harvest</div>

                    <div class="font-bold text-emerald-400 text-sm">{{ $cropCalendar[$farm->crop_type]['harvest'] }}</div>

                </div>

                <div class="bg-slate-700/50 rounded-xl p-3">

                    <div class="text-slate-400 text-xs mb-1">Duration</div>

                    <div class="font-bold text-emerald-400 text-sm">{{ $cropCalendar[$farm->crop_type]['duration'] }}</div>

                </div>

                <div class="bg-slate-700/50 rounded-xl p-3">

                    <div class="text-slate-400 text-xs mb-1">Season</div>

                    <div class="font-bold text-emerald-400 text-sm">{{ $cropCalendar[$farm->crop_type]['season'] }}</div>

                </div>

            </div>

        </div>
        @endif

        <!-- Government Schemes -->
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">
            <h3 class="text-lg font-bold text-white mb-4">🏛️ Govt Schemes</h3>

            <div class="space-y-2">

                @foreach($govSchemes as $scheme)

                    <div class="bg-slate-700/50 rounded-xl p-3 hover:bg-slate-700 transition-all">

                        <h4 class="font-bold text-purple-400 text-sm">{{ $scheme['name'] }}</h4>

                        <p class="text-slate-400 text-xs">{{ $scheme['benefit'] }}</p>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

<!-- Emergency Alerts -->
@if($alerts && count($alerts) > 0)
<div class="mb-6">

    @foreach($alerts as $alert)
        <div class="mb-4 p-4 rounded-2xl border-l-4 @if($alert['type'] === 'danger') bg-red-900/50 border-red-500 @else bg-amber-900/50 border-amber-500 @endif">

            <div class="flex items-start">

                <span class="text-3xl mr-4">{{ $alert['icon'] }}</span>

                <div class="flex-1">

                    <h3 class="font-bold @if($alert['type'] === 'danger') text-red-300 @else text-amber-300 @endif mb-2">
                        @if($alert['type'] === 'danger') 🚨 Emergency Alert @else ⚠️ Warning @endif
                    </h3>

                    <p class="text-slate-300">{{ $alert['message'] }}</p>

                </div>

            </div>

        </div>
    @endforeach

</div>
@endif

<!-- Tips & Notifications -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    <!-- Tips -->
    @if($tips && count($tips) > 0)
    <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">

        <h3 class="text-lg font-bold text-white mb-4">💡 Farming Tips</h3>

        <ul class="space-y-2">
            @foreach($tips as $tip)
                <li class="flex items-start text-slate-300 text-sm">
                    <span class="text-emerald-400 mr-2">✓</span>
                    <span>{{ $tip }}</span>
                </li>
            @endforeach
        </ul>

    </div>
    @endif

    <!-- Notifications -->
    @if($notifications && count($notifications) > 0)
    <div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700">

        <h3 class="text-lg font-bold text-white mb-4">🔔 Notifications</h3>

        <div class="space-y-2">

            @foreach($notifications as $notification)

                <div class="bg-slate-700/50 rounded-xl p-3 flex items-start">

                    <span class="text-2xl mr-3">{{ $notification['icon'] }}</span>

                    <div class="flex-1">

                        <p class="text-slate-300 text-sm">{{ $notification['message'] }}</p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
    @endif

</div>

<!-- Risk History -->
@if($riskHistory && count($riskHistory) > 0)
<div class="bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700 mb-8">

    <h3 class="text-lg font-bold text-white mb-4">📊 Risk History</h3>

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead>

                <tr class="border-b border-slate-700">

                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Date</th>

                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Crop</th>

                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Village</th>

                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Risk Level</th>

                </tr>

            </thead>

            <tbody>

                @foreach($riskHistory as $history)

                    <tr class="border-b border-slate-700/50 hover:bg-slate-700/30 transition-all">

                        <td class="py-3 px-4 text-slate-300">{{ $history['date'] }}</td>

                        <td class="py-3 px-4 text-slate-300">{{ $history['crop'] }}</td>

                        <td class="py-3 px-4 text-slate-300">{{ $history['village'] }}</td>

                        <td class="py-3 px-4">

                            @php
                                $riskBadgeColor = match($history['risk']) {
                                    'LOW' => 'bg-emerald-500',
                                    'MEDIUM' => 'bg-amber-500',
                                    'HIGH' => 'bg-red-500',
                                    default => 'bg-slate-500'
                                };
                            @endphp

                            <span class="px-3 py-1 rounded-full {{ $riskBadgeColor }} text-white text-xs font-bold">
                                {{ $history['risk'] }}
                            </span>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>
@endif

<!-- Feature Buttons -->
<div class="flex gap-3 flex-wrap mb-8">
    <button onclick="toggleHelp()" class="bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
        ❓ Help
    </button>
    <button onclick="toggleDiseaseDetection()" class="bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
        🔬 Disease Detection
    </button>
    <button onclick="toggleVoiceInput()" class="bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
        🎤 Voice Input
    </button>
</div>

<!-- Disease Detection Section (Hidden by default) -->
<div id="disease-detection" class="hidden bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700 mb-8">

    <h3 class="text-lg font-bold text-white mb-4">🔬 Disease Detection</h3>

    <div class="bg-slate-700/50 rounded-xl p-6 text-center">

        <div class="text-6xl mb-4">📷</div>

        <p class="text-slate-300 mb-4">
            Upload a photo of your crop leaves to detect diseases
        </p>

        <div class="border-2 border-dashed border-slate-600 rounded-xl p-8 mb-4">

            <input type="file" id="disease-image" accept="image/*" class="hidden">

            <button onclick="document.getElementById('disease-image').click()" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl transition-all">
                📤 Upload Image
            </button>

        </div>

        <p class="text-amber-400 text-sm">
            ⚠️ Coming soon
        </p>

    </div>

</div>

<!-- Voice Input Section (Hidden by default) -->
<div id="voice-input" class="hidden bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700 mb-8">

    <h3 class="text-lg font-bold text-white mb-4">🎤 Voice Input</h3>

    <div class="bg-slate-700/50 rounded-xl p-6 text-center">

        <div class="text-6xl mb-4">🎙️</div>

        <p class="text-slate-300 mb-4">
            Speak to add farms or get advice
        </p>

        <button onclick="startVoiceRecording()" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-6 rounded-xl transition-all mb-4">
            🎙️ Start Recording
        </button>

        <div id="voice-status" class="text-slate-400 mb-4">
            Click to start
        </div>

        <p class="text-amber-400 text-sm">
            ⚠️ Coming soon
        </p>

    </div>

</div>

<!-- Help Section (Hidden by default) -->
<div id="help-section" class="hidden bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-700 mb-8">

    <h3 class="text-lg font-bold text-white mb-4">❓ Help & Support</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-slate-700/50 rounded-xl p-4">

            <h4 class="font-bold text-white mb-2">📞 Contact Support</h4>

            <p class="text-slate-300 text-sm">
                <strong>Email:</strong> support@agromitra.ai<br>
                <strong>Phone:</strong> +91 98765 43210
            </p>

        </div>

        <div class="bg-slate-700/50 rounded-xl p-4">

            <h4 class="font-bold text-white mb-2">📖 Quick Guide</h4>

            <ul class="text-slate-300 text-sm space-y-1">

                <li>• Add farm details</li>

                <li>• Get weather analysis</li>

                <li>• Receive AI advice</li>

                <li>• Monitor farms</li>

            </ul>

        </div>

    </div>

</div>

<script>
function toggleHelp() {
    const helpSection = document.getElementById('help-section');
    helpSection.classList.toggle('hidden');
}

function toggleDiseaseDetection() {
    const diseaseSection = document.getElementById('disease-detection');
    diseaseSection.classList.toggle('hidden');
}

function toggleVoiceInput() {
    const voiceSection = document.getElementById('voice-input');
    voiceSection.classList.toggle('hidden');
}

function startVoiceRecording() {
    const statusDiv = document.getElementById('voice-status');
    statusDiv.innerHTML = '🎙️ Listening...';
    statusDiv.className = 'text-teal-400 mb-4 font-semibold';

    setTimeout(() => {
        statusDiv.innerHTML = '✅ Complete! (Demo)';
        statusDiv.className = 'text-emerald-400 mb-4 font-semibold';
    }, 2000);
}

function shareOnWhatsApp() {
    const text = encodeURIComponent("AgroMitra AI Advice:\n\n" + document.querySelector('.text-white\\/90').innerText);
    window.open(`https://wa.me/?text=${text}`, '_blank');
}

function shareOnFacebook() {
    const text = encodeURIComponent("Check out AgroMitra AI!");
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}&quote=${text}`, '_blank');
}

function shareOnTwitter() {
    const text = encodeURIComponent("Check out AgroMitra AI! #AgroMitra #FarmingAI");
    window.open(`https://twitter.com/intent/tweet?text=${text}&url=${encodeURIComponent(window.location.href)}`, '_blank');
}
</script>

@endsection
