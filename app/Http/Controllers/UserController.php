<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institution;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    // LISTAR USUARIOS
    public function index(Request $request)
    {
        $query = User::with(['institution', 'area']); // Cargar relaciones optimizadas

        // Filtro de búsqueda (Nombre o Email)
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtro por Rol
        if ($role = $request->input('role')) {
            if($role != 'all') $query->where('role', $role);
        }

        $users = $query->paginate(10); // Paginación real de 10 en 10

        return view('users.index', compact('users'));
    }

    // MOSTRAR FORMULARIO DE CREACIÓN
    public function create()
    {
        $institutions = Institution::all();
        $areas = Area::all();
        return view('users.create', compact('institutions', 'areas'));
    }

    // GUARDAR USUARIO EN BD
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
            'area_id' => ['nullable', 'exists:areas,id'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active',
            'institution_id' => $request->institution_id,
            'area_id' => $request->area_id,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    // (Aquí irían edit, update y destroy después)
}