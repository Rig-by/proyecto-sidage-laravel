<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index()
    {
        // Datos simulados de Instituciones.tsx
        $institutions = [
            (object)[
                'id' => 'IE-001', 'name' => 'IE San Martín de Porres', 'level' => 'Secundaria',
                'director' => 'Juan Pérez García', 'students' => 450, 'teachers' => 28,
                'location' => 'Lima - San Juan de Lurigancho', 'status' => 'Activo'
            ],
            (object)[
                'id' => 'IE-002', 'name' => 'IE Francisco Bolognesi', 'level' => 'Primaria y Secundaria',
                'director' => 'María López Torres', 'students' => 620, 'teachers' => 35,
                'location' => 'Lima - Cercado', 'status' => 'Activo'
            ],
            (object)[
                'id' => 'IE-003', 'name' => 'IE Santa Rosa de Lima', 'level' => 'Inicial y Primaria',
                'director' => 'Carlos Ramos Silva', 'students' => 380, 'teachers' => 22,
                'location' => 'Lima - Breña', 'status' => 'Activo'
            ],
        ];

        return view('manage.institutions.index', compact('institutions'));
    }
}