<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        // Datos simulados
        $areas = [
            (object)['id' => 1, 'name' => 'Dirección de Gestión Pedagógica', 'acronym' => 'DGP', 'manager' => 'Roberto Gómez', 'staff_count' => 15],
            (object)['id' => 2, 'name' => 'Dirección de Gestión Institucional', 'acronym' => 'DGI', 'manager' => 'Elena Rojas', 'staff_count' => 12],
            (object)['id' => 3, 'name' => 'Recursos Humanos', 'acronym' => 'RRHH', 'manager' => 'Carlos Díaz', 'staff_count' => 8],
            (object)['id' => 4, 'name' => 'Administración', 'acronym' => 'ADM', 'manager' => 'Sofía M.', 'staff_count' => 10],
        ];

        return view('manage.areas.index', compact('areas'));
    }
}