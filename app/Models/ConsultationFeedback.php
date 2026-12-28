<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationFeedback extends Model
{
    protected $table = 'consultation_feedbacks';

    protected $fillable = ['consultation_id', 'rating', 'comment'];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(AiConsultation::class, 'consultation_id');
    }
}
