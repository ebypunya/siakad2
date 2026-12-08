<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'academic_period_id',
        'student_id',
        'course_name',
        'sks',
        'letter_grade',
        'score',
        'grade_point',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'score' => 'decimal:2',
            'grade_point' => 'decimal:2',
        ];
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
