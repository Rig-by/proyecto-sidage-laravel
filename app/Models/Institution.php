<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = ['name', 'modular_code', 'level', 'director_name', 'status', 'region'];

    // AGREGA ESTA FUNCIÓN
    // App/Models/Institution.php
public function processes()
{
    return $this->belongsToMany(Process::class, 'institution_process')
                ->withPivot('user_id', 'status')
                ->withTimestamps();
}
}