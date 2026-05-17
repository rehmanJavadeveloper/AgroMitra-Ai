@extends('layouts.master')

@section('content')

<div class="max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        🌾 Add Your Farm
    </h1>

    <div class="bg-white rounded-lg shadow-lg p-8">

        <form method="POST" action="{{ route('farms.store') }}">

            @csrf

            <!-- Crop Type -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Crop Type *
                </label>

                <select name="crop_type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

                    <option value="">Select Crop Type</option>

                    <option value="Wheat">Wheat (गेहूं)</option>

                    <option value="Rice">Rice (चावल)</option>

                    <option value="Cotton">Cotton (कपास)</option>

                    <option value="Sugarcane">Sugarcane (गन्ना)</option>

                    <option value="Maize">Maize (मक्का)</option>

                    <option value="Soybean">Soybean (सोयाबीन)</option>

                    <option value="Groundnut">Groundnut (मूंगफली)</option>

                    <option value="Mustard">Mustard (सरसों)</option>

                    <option value="Potato">Potato (आलू)</option>

                    <option value="Tomato">Tomato (टमाटर)</option>

                    <option value="Onion">Onion (प्याज)</option>

                    <option value="Other">Other (अन्य)</option>

                </select>

            </div>

            <!-- Crop Stage -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Crop Stage *
                </label>

                <select name="crop_stage" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

                    <option value="">Select Crop Stage</option>

                    <option value="Sowing">Sowing (बुवाई)</option>

                    <option value="Germination">Germination (अंकुरण)</option>

                    <option value="Vegetative">Vegetative (वनस्पति)</option>

                    <option value="Flowering">Flowering (फूलना)</option>

                    <option value="Fruiting">Fruiting (फलना)</option>

                    <option value="Near Harvest">Near Harvest (कटाई के पास)</option>

                    <option value="Harvested">Harvested (कटाई पूर्ण)</option>

                </select>

            </div>

            <!-- Farm Size -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Farm Size (in Acres) *
                </label>

                <input type="number" name="farm_size" placeholder="e.g., 2.5" step="0.1" min="0.1" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

                <p class="text-sm text-gray-500 mt-1">
                    Enter your farm size in acres
                </p>

            </div>

            <!-- Village -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Village Name *
                </label>

                <input type="text" name="village" placeholder="e.g., Rampur Village" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">

            </div>

            <!-- Location Detection -->
            <div class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200">

                <div class="flex items-center mb-2">

                    <span class="text-2xl mr-2">📍</span>

                    <span class="font-semibold text-green-800">
                        Location Detection
                    </span>

                </div>

                <p class="text-sm text-green-700 mb-3">
                    We'll automatically detect your location for accurate weather data
                </p>

                <div id="location-status" class="text-sm text-gray-600">
                    Detecting your location...
                </div>

            </div>

            <!-- Hidden Fields -->
            <input type="hidden" name="latitude" id="latitude">

            <input type="hidden" name="longitude" id="longitude">

            <!-- Submit Button -->
            <div class="flex gap-4">

                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow transition duration-200">

                    🌱 Save Farm & Get AI Advice

                </button>

                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg shadow transition duration-200">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<script>

navigator.geolocation.getCurrentPosition(

    function(position) {

        document.getElementById('latitude').value = position.coords.latitude;

        document.getElementById('longitude').value = position.coords.longitude;

        document.getElementById('location-status').innerHTML =
            '<span class="text-green-600 font-semibold">✓ Location detected successfully!</span>';

    },

    function(error) {

        document.getElementById('location-status').innerHTML =
            '<span class="text-red-600">⚠ Could not detect location. Please enable location services.</span>';

    }

);

</script>

@endsection
