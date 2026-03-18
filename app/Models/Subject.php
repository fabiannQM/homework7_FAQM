<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\EvaluableActivity;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function evaluableActivities(): HasMany
    {
        return $this->hasMany(EvaluableActivity::class);
    }
}
