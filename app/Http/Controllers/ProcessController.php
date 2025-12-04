<?php

namespace App\Http\Controllers;

use App\Models\Process;
use App\Models\Area;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcessController extends Controller
{
    // VISTA: PROCESOS ACTIVOS
    public function index(Request $request)
    {
        $query = Process::with(['area', 'responsible'])->where('status', '!=', 'completed');

        // Filtros
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($area = $request->input('area_id')) {
            $query->where('area_id', $area);
        }
        if ($year = $request->input('year')) {
            $query->whereYear('start_date', $year);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $processes = $query->latest()->paginate(9);
        $areas = Area::all();
        
        // Obtener años disponibles (Compatible con SQLite)
        $years = Process::select(DB::raw('strftime("%Y", start_date) as year'))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $totalInstitutions = Institution::count();

        return view('processes.active', compact('processes', 'areas', 'years', 'totalInstitutions'));
    }

    // VISTA: ARCHIVO
    public function archived(Request $request)
    {
        $query = Process::with(['area'])->where('status', 'completed');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $processes = $query->latest()->paginate(9);
        $areas = Area::all();
        
        $years = Process::where('status', 'completed')
            ->select(DB::raw('strftime("%Y", start_date) as year'))
            ->distinct()
            ->pluck('year');

        return view('processes.archived', compact('processes', 'areas', 'years'));
    }

    // CREAR
    public function create()
    {
        $areas = Area::all();
        $users = User::where('role', '!=', 'student')->get();
        return view('processes.create', compact('areas', 'users'));
    }

    // GUARDAR (STORE)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'area_id' => 'required|exists:areas,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'responsible_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'total_institutions' => 'required|integer|min:1',
            'objectives' => 'nullable|array',
            'required_documents' => 'nullable|array',
        ]);

        // Valores por defecto
        $data['status'] = 'open';
        $data['progress'] = 0;
        $data['assigned_institutions'] = 0;
        
        // Limpiar arrays vacíos
        $data['objectives'] = isset($data['objectives']) ? array_values(array_filter($data['objectives'])) : [];
        $data['required_documents'] = isset($data['required_documents']) ? array_values(array_filter($data['required_documents'])) : [];

        Process::create($data);

        return redirect()->route('processes.active')->with('success', 'Proceso creado exitosamente.');
    }

    // EDITAR
    public function edit(Process $process)
    {
        $areas = Area::all();
        $users = User::where('role', '!=', 'student')->get();
        return view('processes.edit', compact('process', 'areas', 'users'));
    }

    // ACTUALIZAR (UPDATE)
    public function update(Request $request, Process $process)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'area_id' => 'required|exists:areas,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'responsible_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,pending,completed',
            'progress' => 'required|integer|min:0|max:100',
            'objectives' => 'nullable|array',
            'required_documents' => 'nullable|array',
        ]);

        // Limpiar arrays vacíos
        $data['objectives'] = isset($data['objectives']) ? array_values(array_filter($data['objectives'])) : [];
        $data['required_documents'] = isset($data['required_documents']) ? array_values(array_filter($data['required_documents'])) : [];

        $process->update($data);

        if ($request->status === 'completed') {
            return redirect()->route('processes.archived')->with('success', 'Proceso archivado.');
        }

        return redirect()->route('processes.active')->with('success', 'Proceso actualizado.');
    }

    // ELIMINAR
    public function destroy(Process $process)
    {
        $process->delete();
        return back()->with('success', 'Proceso eliminado.');
    }
}