<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Center extends Model
{
    use HasFactory;

    protected $fillable = [
        'center_code',
        'company_id',
        'center_type_id',
        'name',
        'address_detail',
        'province_id',
        'ward_id',
        'contact_phone',
        'director_name',
        'establishment_decision_number',
        'effective_date',
        'expiry_date',
        'email',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    public function type(): BelongsTo
    {
        return $this->belongsTo(CenterType::class, 'center_type_id');
    }

    public function centerType(): BelongsTo
    {
        return $this->belongsTo(CenterType::class, 'center_type_id');
    }
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
    public function teachingContents(): BelongsToMany
    {
        return $this->belongsToMany(TeachingContent::class, 'center_teaching_content');
    }
    public function targets(): BelongsToMany
    {
        return $this->belongsToMany(Target::class, 'center_target');
    }

    public function evidences(): MorphMany
    {
        return $this->morphMany(Evidence::class, 'evidenceable');
    }
}
