<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Process;
use App\Models\Institution;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Estadísticas de Tarjetas (KPIs)
        $totalActive = Process::where('status', '!=', 'completed')->count();
        
        // Asumiendo que 'pending' en procesos se refiere a informes pendientes o procesos por revisar
        $pendingReports = Process::where('status', 'pending')->count();
        
        // Procesos cuya fecha de fin es en los próximos 7 días
        $upcomingDeadlinesCount = Process::where('status', '!=', 'completed')
            ->whereBetween('end_date', [Carbon::now(), Carbon::now()->addDays(7)])
            ->count();

        $assignedInstitutions = Institution::whereHas('processes', function($q) {
            $q->where('status', '!=', 'completed');
        })->count();

        // 2. Tabla de Próximos Vencimientos (DeadlinesTable)
        $deadlines = Process::with('institution')
            ->where('status', '!=', 'completed')
            ->whereNotNull('end_date')
            ->where('end_date', '>=', Carbon::now())
            ->orderBy('end_date', 'asc')
            ->limit(5)
            ->get()
            ->map(function($process) {
                $daysLeft = Carbon::now()->diffInDays(Carbon::parse($process->end_date), false);
                $daysLeft = abs((int)$daysLeft); // Valor absoluto para mostrar días restantes
                
                // Determinar prioridad basada en días restantes
                $priority = 'success';
                if ($daysLeft <= 2) $priority = 'error';
                elseif ($daysLeft <= 5) $priority = 'warning';

                return (object)[
                    'id' => $process->id,
                    'title' => $process->name,
                    'institution' => $process->institution ? $process->institution->name : 'Sin Institución',
                    'dueDate' => Carbon::parse($process->end_date)->format('d/m/Y'),
                    'daysLeft' => $daysLeft,
                    'priority' => $priority
                ];
            });

        // 3. Actividad Reciente (ActivityTimeline)
        // Usamos los últimos procesos creados o actualizados como "actividad"
        $activities = Process::with(['responsible', 'area'])
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->map(function($process) {
                return (object)[
                    'id' => $process->id,
                    'type' => $process->status === 'completed' ? 'success' : 'info',
                    'title' => $process->status === 'completed' ? 'Proceso completado' : 'Proceso actualizado',
                    'description' => "{$process->name} - " . ($process->area ? $process->area->name : 'General'),
                    'time' => $process->updated_at->diffForHumans(),
                    'user' => $process->responsible ? $process->responsible->name : 'Sistema'
                ];
            });

        // 4. Datos para el Gráfico (Simulado para Chart.js basado en meses)
        // Aquí agrupamos procesos completados vs creados por mes
        $currentYear = date('Y');
        $chartData = collect(range(1, 6))->map(function($month) use ($currentYear) {
            $date = Carbon::createFromDate($currentYear, $month, 1);
            return [
                'mes' => $date->format('M'),
                'completados' => Process::whereYear('end_date', $currentYear)->whereMonth('end_date', $month)->where('status', 'completed')->count(),
                'pendientes' => Process::whereYear('start_date', $currentYear)->whereMonth('start_date', $month)->where('status', '!=', 'completed')->count(),
            ];
        });

        return view('dashboard', compact(
            'totalActive', 
            'pendingReports', 
            'upcomingDeadlinesCount', 
            'assignedInstitutions',
            'deadlines',
            'activities',
            'chartData'
        ));
    }
}