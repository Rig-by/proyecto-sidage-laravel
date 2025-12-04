<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function download()
    {
        // Datos basados en ReportesInformacion.tsx
        $reports = [
            (object)[
                'id' => 'REP-001', 'name' => 'Reporte de Matrícula 2024', 'type' => 'Matrícula',
                'period' => '2024 - Anual', 'institution' => 'IE San Martín',
                'date' => '2024-10-15', 'format' => 'PDF', 'size' => '2.4 MB', 'status' => 'Disponible'
            ],
            (object)[
                'id' => 'REP-002', 'name' => 'Evaluación Docente - Octubre', 'type' => 'Evaluación',
                'period' => '2024 - Octubre', 'institution' => 'IE Bolognesi',
                'date' => '2024-10-10', 'format' => 'Excel', 'size' => '1.8 MB', 'status' => 'Disponible'
            ],
            (object)[
                'id' => 'REP-003', 'name' => 'Estadísticas Mensuales', 'type' => 'Estadística',
                'period' => '2024 - Septiembre', 'institution' => 'UGEL Lima',
                'date' => '2024-10-01', 'format' => 'PDF', 'size' => '3.2 MB', 'status' => 'Disponible'
            ],
        ];
        return view('reports.info.download', compact('reports'));
    }

    public function grade()
    {
        // Simulación para "Calificar Informes"
        $pending = [
            (object)['id' => 'INF-005', 'name' => 'Plan Anual de Trabajo', 'institution' => 'IE Santa Rosa', 'submitted_at' => '2024-10-18', 'status' => 'Pendiente'],
            (object)['id' => 'INF-006', 'name' => 'Informe de Gestión', 'institution' => 'IE José Olaya', 'submitted_at' => '2024-10-17', 'status' => 'Revisión'],
        ];
        return view('reports.info.grade', compact('pending'));
    }

    // Métodos placeholder para las demás vistas
    public function consolidated() { return view('reports.info.download', ['reports' => []]); } // Reutilizamos vista o crea una nueva
    public function byUser() { return view('reports.info.download', ['reports' => []]); }
    public function userSummary() { return view('reports.info.download', ['reports' => []]); }
    public function institutionSummary() { return view('reports.info.download', ['reports' => []]); }
}