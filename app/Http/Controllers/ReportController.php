<?php

namespace App\Http\Controllers;

use App\Models\Process;
use App\Models\Institution;
use App\Models\User;
use App\Models\Area;
use App\Models\Assignment; // Importamos el nuevo modelo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // ==========================================
    // 1. VISTA: INFORMES PENDIENTES (Grade)
    // ==========================================
    public function grade(Request $request)
    {
        // Consulta base: Asignaciones pendientes
        $query = Assignment::with(['process', 'institution', 'responsible'])
            ->where('status', 'pending');

        // --- Filtros ---
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->whereHas('process', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('institution', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('responsible', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        // Simulación de prioridad y nivel (ya que no están en la BD, usaremos lógica o campos simulados)
        // En un caso real, deberías agregar 'priority' a la tabla processes o assignments.
        
        $assignments = $query->latest('updated_at')->paginate(10);

        // --- Estadísticas para las Cards (KPIs) ---
        // Calculamos sobre el total sin paginar
        $allPending = Assignment::where('status', 'pending')->with('process')->get();
        
        $stats = [
            'total' => $allPending->count(),
            'overdue' => $allPending->filter(function($a) {
                return optional($a->process->end_date)->isPast();
            })->count(),
            'due_today' => $allPending->filter(function($a) {
                return optional($a->process->end_date)->isToday();
            })->count(),
            // Simulamos prioridad alta si vence en menos de 3 días
            'high_priority' => $allPending->filter(function($a) {
                return optional($a->process->end_date)->diffInDays(now()) <= 3 && !optional($a->process->end_date)->isPast();
            })->count(),
        ];

        return view('reports.pending', compact('assignments', 'stats'));
    }

    // ==========================================
    // 2. VISTA: TODOS LOS INFORMES (Download)
    // ==========================================
    public function download(Request $request)
    {
        // Listado de todas las asignaciones
        $query = Assignment::with(['process.area', 'institution']);

        if ($search = $request->input('search')) {
            $query->whereHas('process', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('institution', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $assignments = $query->latest('updated_at')->paginate(10);

        return view('reports.all', compact('assignments'));
    }

    // ==========================================
    // 3. VISTA: ASIGNACIÓN MASIVA (Assignment)
    // ==========================================
    public function assignment(Request $request)
    {
        $activeProcesses = Process::where('status', '!=', 'completed')->get();
        $selectedProcessId = $request->input('process_id') ?? ($activeProcesses->first()->id ?? null);
        
        $institutions = collect([]);
        $assignedStats = ['assigned' => 0, 'pending' => 0];

        if ($selectedProcessId) {
            $institutions = Institution::leftJoin('institution_process', function($join) use ($selectedProcessId) {
                $join->on('institutions.id', '=', 'institution_process.institution_id')
                     ->where('institution_process.process_id', '=', $selectedProcessId);
            })
            ->leftJoin('users', 'institution_process.user_id', '=', 'users.id')
            ->select(
                'institutions.*', 
                'institution_process.user_id as responsible_id',
                'users.name as responsible_name',
                'institution_process.status as assignment_status'
            )
            ->get();

            $assignedStats['assigned'] = $institutions->whereNotNull('responsible_id')->count();
            $assignedStats['pending'] = $institutions->whereNull('responsible_id')->count();
        }

        $users = User::where('role', '!=', 'student')->get();
        $areas = Area::all();

        return view('reports.assignment', compact('activeProcesses', 'selectedProcessId', 'institutions', 'users', 'areas', 'assignedStats'));
    }

    // ==========================================
    // 4. ACCIÓN: GUARDAR ASIGNACIÓN (Store)
    // ==========================================
    public function storeAssignment(Request $request)
    {
        $request->validate([
            'process_id' => 'required|exists:processes,id',
            'institution_ids' => 'required|array',     
            'institution_ids.*' => 'exists:institutions,id',
            'user_id' => 'required|exists:users,id',   
        ]);

        $processId = $request->process_id;
        $userId = $request->user_id;
        $institutionIds = $request->institution_ids;

        foreach ($institutionIds as $instId) {
            $exists = DB::table('institution_process')
                ->where('process_id', $processId)
                ->where('institution_id', $instId)
                ->exists();

            if ($exists) {
                DB::table('institution_process')
                    ->where('process_id', $processId)
                    ->where('institution_id', $instId)
                    ->update([
                        'user_id' => $userId,
                        'status' => 'assigned',
                        'updated_at' => now()
                    ]);
            } else {
                DB::table('institution_process')->insert([
                    'process_id' => $processId,
                    'institution_id' => $instId,
                    'user_id' => $userId,
                    'status' => 'assigned',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        return back()->with('success', 'Se han asignado ' . count($institutionIds) . ' instituciones al usuario seleccionado.');
    }

    public function consolidated() { return redirect()->route('reports.all'); }
    public function byUser() { return redirect()->route('reports.all'); }
}