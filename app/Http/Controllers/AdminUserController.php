<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        // Simulamos usuarios que son administradores
        $admins = [
            (object)[
                'id' => 1, 'name' => 'Admin Principal', 'email' => 'admin@sidage.edu.pe',
                'role' => 'Superadmin', 'status' => 'Activo', 'last_login' => 'Hace 5 min'
            ],
            (object)[
                'id' => 2, 'name' => 'Soporte Técnico', 'email' => 'soporte@sidage.edu.pe',
                'role' => 'Admin', 'status' => 'Activo', 'last_login' => 'Hace 2 horas'
            ],
        ];

        return view('manage.admins.index', compact('admins'));
    }
}