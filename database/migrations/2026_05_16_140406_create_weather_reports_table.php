<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('weather_reports', function (Blueprint $table) {

        $table->id();

        $table->foreignId('farm_id')
              ->constrained()
              ->onDelete('cascade');

        $table->integer('rain_probability');

        $table->float('wind_speed');

        $table->integer('humidity');

        $table->float('temperature');

        $table->string('risk_level');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_reports');
    }
};
