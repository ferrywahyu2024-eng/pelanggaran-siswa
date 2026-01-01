<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Violation extends Model
{
    protected $fillable = ['name', 'category', 'points', 'description'];

    public function studentViolations(): HasMany
    {
        return $this->hasMany(StudentViolation::class, 'violation_id');
    }
}
