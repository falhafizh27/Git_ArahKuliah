<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['code', 'name', 'semester', 'sks', 'description'];

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(AiConsultation::class);
    }
}
