<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicPeriod extends Model
{
    protected $fillable = [
        'name',
        'semester',
        'start_date',
        'end_date',
        'krs_start_date',
        'krs_end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'krs_start_date' => 'date',
            'krs_end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
