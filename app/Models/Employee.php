<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'center_id',
        'position_id',
        'education_level_id',
        'full_name',
        'birth_date',
        'id_number',
        'is_vietnamese',
        'education_level',
        'education_title',
        'pedagogical_certificate',
        'professional_certificate',
        'other',
    ];

    protected $casts = [
        'is_vietnamese' => 'boolean',
        'birth_date' => 'date',
    ];

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }
    public function evidences(): MorphMany
    {
        return $this->morphMany(Evidence::class, 'evidenceable');
    }
}
