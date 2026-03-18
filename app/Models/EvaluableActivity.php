<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluableActivity extends Model
{
    protected $fillable = [
        'subject_id',
        'activity_type',
        'grade',
        'max_grade',
        'activity_date',
        'notes',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'grade' => 'float',
        'max_grade' => 'float',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
