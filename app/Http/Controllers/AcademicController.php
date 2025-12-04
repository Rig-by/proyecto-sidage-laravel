<?php
namespace App\Http\Controllers;

use App\Models\AcademicRecord;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicController extends Controller
{
    // VISTA 1: CONSULTAR AVANCES (Resumen por Estudiante)
    public function consult(Request $request)
    {
        // Agrupamos notas por estudiante para sacar promedios
        $query = User::where('role', 'student')
            ->with(['institution', 'academicRecords']);

        // Buscador
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $students = $query->paginate(10);

        // Transformamos los datos para la vista (calculamos promedio al vuelo)
        $advances = $students->map(function ($student) {
            $records = $student->academicRecords;
            $average = $records->avg('score') ?? 0;
            $attendance = $records->avg('attendance') ?? 0;
            
            // Determinar estado basado en promedio
            $status = match(true) {
                $average >= 17 => 'Destacado',
                $average >= 13 => 'Aprobado',
                default => 'Regular'
            };

            return (object)[
                'id' => $student->id,
                'student' => $student->name,
                'institution' => $student->institution->name ?? 'Sin Asignar',
                'grade' => $records->first()->grade_level ?? 'S/N', // Toma el grado del primer registro
                'average' => number_format($average, 1),
                'attendance' => number_format($attendance, 0) . '%',
                'status' => $status
            ];
        });

        return view('academic.consult', ['advances' => $advances, 'links' => $students->links()]);
    }

    // VISTA 2: GESTIONAR AVANCES (Listado detallado y Crear)
    public function manage(Request $request)
    {
        // Listamos los registros individuales
        $records = AcademicRecord::with(['student', 'institution'])->latest()->get();
        
        // Cargamos estudiantes para el select del formulario
        $students = User::where('role', 'student')->get(); 

        return view('academic.manage', compact('records', 'students'));
    }

    // GUARDAR NUEVO AVANCE (Formulario del Modal)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'course' => 'required|string',
            'score' => 'required|numeric|min:0|max:20',
            'period' => 'required|string',
            'grade_level' => 'required|string', // Lo pedimos en el form o lo inferimos
        ]);

        // Buscamos la institución del estudiante
        $student = User::find($request->user_id);
        
        AcademicRecord::create([
            'user_id' => $request->user_id,
            'institution_id' => $student->institution_id ?? 1, // Fallback si no tiene inst
            'course' => $request->course,
            'period' => $request->period,
            'score' => $request->score,
            'attendance' => 90, // Valor por defecto o agrega un campo al form
            'grade_level' => '5to Secundaria', // Valor por defecto o campo extra
            'status' => $request->score >= 13 ? 'approved' : 'failed',
        ]);

        return redirect()->route('academic.manage')->with('success', 'Nota registrada correctamente.');
    }
}