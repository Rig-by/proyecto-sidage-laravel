<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear Áreas
        \App\Models\Area::create(['name' => 'Dirección de Gestión Pedagógica', 'acronym' => 'DGP']);
        \App\Models\Area::create(['name' => 'Recursos Humanos', 'acronym' => 'RRHH']);

        // Crear Instituciones
        \App\Models\Institution::create(['name' => 'IE San Martín', 'level' => 'Secundaria', 'status' => 'active']);
        \App\Models\Institution::create(['name' => 'IE Bolognesi', 'level' => 'Primaria', 'status' => 'active']);

        // Usuario Admin por defecto (si no lo tienes)
        // \App\Models\User::factory()->create([
        //     'name' => 'Admin',
        //     'email' => 'admin@sidage.com',
        //     'password' => bcrypt('12345678'),
        //     'role' => 'admin'
        // ]);

        // ... código anterior ...

        // 1. Crear un Estudiante de prueba
        $student = \App\Models\User::create([
            'name' => 'Estudiante Ejemplo',
            'email' => 'alumno@sidage.edu.pe',
            'phone' => '999888777',
            'password' => bcrypt('12345678'),
            'role' => 'student',
            'status' => 'active',
            'institution_id' => 1, // Asumiendo que ya creaste instituciones antes
            'area_id' => null,
        ]);

        // 2. Crear Notas para ese estudiante
        \App\Models\AcademicRecord::create([
            'user_id' => $student->id,
            'institution_id' => 1,
            'course' => 'Matemática',
            'period' => '2024 - Trimestre 3',
            'score' => 18,
            'attendance' => 95,
            'grade_level' => '5to Secundaria',
            'status' => 'approved'
        ]);

        \App\Models\AcademicRecord::create([
            'user_id' => $student->id,
            'institution_id' => 1,
            'course' => 'Comunicación',
            'period' => '2024 - Trimestre 3',
            'score' => 16,
            'attendance' => 90,
            'grade_level' => '5to Secundaria',
            'status' => 'approved'
        ]);
    }
}
