<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = ['name', 'modular_code', 'level', 'director_name', 'status', 'region'];
}