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
    Schema::create('ai_advices', function (Blueprint $table) {

        $table->id();

        $table->foreignId('farm_id')
              ->constrained()
              ->onDelete('cascade');

        $table->longText('advice_text');

        $table->timestamp('generated_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_advices');
    }
};
