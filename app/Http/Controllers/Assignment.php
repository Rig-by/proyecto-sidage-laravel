<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Assignment extends Pivot
{
    protected $table = 'institution_process';
    
    // Indicamos que es un modelo con incrementing ID y timestamps
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'process_id', 
        'institution_id', 
        'user_id', 
        'status'
    ];

    // Relaciones
    public function process()
    {
        return $this->belongsTo(Process::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}