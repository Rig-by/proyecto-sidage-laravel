<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Assignment extends Pivot
{
    // Vinculamos este modelo a la tabla pivote que creaste en la migración
    protected $table = 'institution_process';
    
    // Importante: indicamos que tiene ID autoincremental y fechas (timestamps)
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'process_id', 
        'institution_id', 
        'user_id', 
        'status'
    ];

    // Relación con el Proceso
    public function process()
    {
        return $this->belongsTo(Process::class);
    }

    // Relación con la Institución
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    // Relación con el Responsable (Usuario)
    public function responsible()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}