<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAdvice extends Model
{
    protected $table = 'ai_advices';
    protected $fillable = [
        'farm_id',
        'advice_text',
        'generated_at',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}