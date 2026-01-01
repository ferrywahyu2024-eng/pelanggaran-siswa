<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = ['nis', 'name', 'email', 'class_id', 'date_of_birth', 'gender', 'phone_parent'];
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function class(): BelongsTo
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(StudentViolation::class, 'student_id');
    }

    public function studentPoint(): HasOne
    {
        return $this->hasOne(StudentPoint::class, 'student_id');
    }

    public function getTotalPoints()
    {
        return $this->violations()->sum('points');
    }

    public function getStatusByPoints()
    {
        $totalPoints = $this->getTotalPoints();

        if ($totalPoints < 50) {
            return 'Normal';
        } elseif ($totalPoints < 75) {
            return 'Perhatian';
        } elseif ($totalPoints < 100) {
            return 'Pembinaan';
        } else {
            return 'Panggil Orang Tua';
        }
    }
}
