<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicRecord extends Model
{
    protected $fillable = [
        'user_id', 'institution_id', 'course', 'period', 
        'score', 'attendance', 'grade_level', 'status'
    ];

    // Relación con el Estudiante
    public function student() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con la Institución
    public function institution() {
        return $this->belongsTo(Institution::class);
    }
}