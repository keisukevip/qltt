<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Evidence extends Model
{
    use HasFactory;

    protected $table = 'evidences';

    protected $fillable = [
        'evidenceable_type',
        'evidenceable_id',
        'category',
        'original_filename',
        'stored_path',
    ];

    public function evidenceable(): MorphTo
    {
        return $this->morphTo();
    }
}
