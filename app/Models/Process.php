<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Process extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'area_id', 
        'responsible_id', 
        'start_date', 
        'end_date', 
        'status',
        'objectives', 
        'required_documents', 
        'total_institutions', 
        'assigned_institutions', 
        'progress'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'objectives' => 'array',
        'required_documents' => 'array',
    ];

    public function area() {
        return $this->belongsTo(Area::class);
    }

    public function responsible() {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}