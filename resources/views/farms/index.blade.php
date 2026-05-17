@extends('layouts.master')

@section('content')

<div class="mb-6 flex justify-between items-center">

    <h1 class="text-3xl font-bold text-gray-800">
        🌾 My Farms
    </h1>

    <div class="flex gap-3">

        <a href="{{ route('farms.export.csv') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded shadow">
            📥 Export CSV
        </a>

        <a href="{{ route('farms.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded shadow">
            ➕ Add New Farm
        </a>

    </div>

</div>

@if($farms->count() > 0)

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($farms as $farm)

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-200">

                <!-- Farm Header -->
                <div class="bg-green-600 p-4 text-white">

                    <h2 class="text-xl font-bold">{{ $farm->crop_type }}</h2>

                    <p class="text-green-100 text-sm">{{ $farm->village }}</p>

                </div>

                <!-- Farm Body -->
                <div class="p-5">

                    <div class="space-y-3 mb-4">

                        <div class="flex justify-between">
                            <span class="text-gray-600">Stage:</span>
                            <span class="font-semibold">{{ $farm->crop_stage }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Size:</span>
                            <span class="font-semibold">{{ $farm->farm_size }} acres</span>
                        </div>

                    </div>

                    @php
                        $weather = $farm->weatherReport;
                        $advice = $farm->aiAdvice;
                    @endphp

                    @if($weather)

                        <div class="border-t pt-4 mb-4">

                            <h3 class="font-bold text-gray-800 mb-2">🌦 Weather</h3>

                            <div class="grid grid-cols-2 gap-2 text-sm">

                                <div>
                                    <span class="text-gray-600">Temp:</span>
                                    <span class="font-semibold">{{ $weather->temperature }}°C</span>
                                </div>

                                <div>
                                    <span class="text-gray-600">Humidity:</span>
                                    <span class="font-semibold">{{ $weather->humidity }}%</span>
                                </div>

                                <div>
                                    <span class="text-gray-600">Wind:</span>
                                    <span class="font-semibold">{{ $weather->wind_speed }} km/h</span>
                                </div>

                                <div>
                                    <span class="text-gray-600">Risk:</span>
                                    @php
                                        $riskColor = match($weather->risk_level) {
                                            'LOW' => 'text-green-600',
                                            'MEDIUM' => 'text-yellow-600',
                                            'HIGH' => 'text-red-600',
                                            default => 'text-gray-600'
                                        };
                                    @endphp
                                    <span class="font-semibold {{ $riskColor }}">{{ $weather->risk_level }}</span>
                                </div>

                            </div>

                        </div>

                    @endif

                    @if($advice)

                        <div class="border-t pt-4">

                            <h3 class="font-bold text-gray-800 mb-2">🤖 AI Advice</h3>

                            <p class="text-gray-700 text-sm line-clamp-3">
                                {{ Str::limit($advice->advice_text, 150) }}
                            </p>

                        </div>

                    @endif

                </div>

                <!-- Farm Footer -->
                <div class="bg-gray-50 px-5 py-3 flex gap-2">

                    <a href="#" class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white text-sm py-2 rounded">
                        View Details
                    </a>

                    <a href="#" class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white text-sm py-2 rounded">
                        Refresh
                    </a>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="bg-white rounded-lg shadow p-8 text-center">

        <div class="text-6xl mb-4">🌾</div>

        <h2 class="text-2xl font-bold text-gray-800 mb-2">No Farms Yet</h2>

        <p class="text-gray-600 mb-6">Start by adding your first farm to get AI-powered farming advice.</p>

        <a href="{{ route('farms.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded shadow">
            ➕ Add Your First Farm
        </a>

    </div>

@endif

@endsection
