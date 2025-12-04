<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormReportController extends Controller
{
    public function efficiency()
    {
        // Datos basados en EficienciaEducativa.tsx
        $data = [
            (object)['institution' => 'IE San Martín', 'approved' => 245, 'failed' => 15, 'efficiency' => 94.2, 'attendance' => 92.5],
            (object)['institution' => 'IE Bolognesi', 'approved' => 298, 'failed' => 22, 'efficiency' => 93.1, 'attendance' => 90.8],
            (object)['institution' => 'IE Santa Rosa', 'approved' => 187, 'failed' => 18, 'efficiency' => 91.2, 'attendance' => 89.3],
            (object)['institution' => 'IE José Olaya', 'approved' => 156, 'failed' => 9, 'efficiency' => 94.5, 'attendance' => 93.2],
        ];
        return view('reports.forms.efficiency', compact('data'));
    }

    public function topStudents()
    {
        // Simulación de Primeros Puestos
        $students = [
            (object)['rank' => 1, 'student' => 'Ana González', 'institution' => 'IE José Olaya', 'grade' => '5to Sec', 'average' => 19.5],
            (object)['rank' => 2, 'student' => 'Juan Pérez', 'institution' => 'IE San Martín', 'grade' => '5to Sec', 'average' => 19.2],
            (object)['rank' => 3, 'student' => 'María López', 'institution' => 'IE Bolognesi', 'grade' => '5to Sec', 'average' => 18.9],
        ];
        return view('reports.forms.top-students', compact('students'));
    }

    public function annualHours()
    {
        // Simulación de Horas AIP/CRT
        $records = [
            (object)['institution' => 'IE San Martín', 'responsible' => 'Prof. Carlos', 'planned_hours' => 1200, 'executed_hours' => 1150, 'progress' => 95],
            (object)['institution' => 'IE Bolognesi', 'responsible' => 'Prof. Luisa', 'planned_hours' => 1200, 'executed_hours' => 1080, 'progress' => 90],
        ];
        return view('reports.forms.annual-hours', compact('records'));
    }
}