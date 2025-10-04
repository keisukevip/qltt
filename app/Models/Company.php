<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_code',
        'name',
        'province_id',
        'ward_id',
        'address',
        'director_full_name',
        'phone',
        'email',
    ];

    public function centers(): HasMany
    {
        return $this->hasMany(Center::class);
    }
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}
