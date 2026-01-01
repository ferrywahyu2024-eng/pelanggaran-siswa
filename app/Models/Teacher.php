<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = ['nip', 'name', 'email', 'phone'];

    public function studentViolations(): HasMany
    {
        return $this->hasMany(StudentViolation::class, 'teacher_id');
    }
}
