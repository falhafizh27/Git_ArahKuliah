<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiConsultation extends Model
{
    protected $fillable = ['user_id', 'course_id', 'question', 'ai_response', 'category_tag'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(ConsultationFeedback::class, 'consultation_id');
    }
}
