<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Area;
use App\Models\Institution;
use App\Models\Process;
use App\Models\Assignment;
use App\Models\AcademicRecord;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. ÁREAS DE GESTIÓN
        // ==========================================
        $areaDGP = Area::create(['name' => 'Dirección de Gestión Pedagógica', 'description' => 'Supervisión de aprendizaje', 'status' => 'active']);
        $areaAGI = Area::create(['name' => 'Área de Gestión Institucional', 'description' => 'Infraestructura y administración', 'status' => 'active']);
        $areaRRHH = Area::create(['name' => 'Recursos Humanos', 'description' => 'Gestión de personal', 'status' => 'active']);

        // ==========================================
        // 2. USUARIOS DEL SISTEMA
        // ==========================================
        
        // 2.1 Administrador Principal
        User::create([
            'name' => 'Bruno Beltran',
            'email' => 'admin@sige.pe',
            'password' => Hash::make('password'), // Contraseña: password
            'role' => 'admin',
            'status' => 'active',
            'area_id' => $areaAGI->id,
        ]);

        // 2.2 Especialistas (Usuarios que revisan informes) - Creamos 8
        $specialists = [];
        $names = ['María González', 'Carlos Rodríguez', 'Ana López', 'Pedro Sánchez', 'Laura Fernández', 'Jorge Quispe', 'Elena Mamani', 'Ricardo Palma'];
        
        foreach ($names as $index => $name) {
            $specialists[] = User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@sige.pe',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'area_id' => ($index % 2 == 0) ? $areaDGP->id : $areaAGI->id,
            ]);
        }

        // ==========================================
        // 3. INSTITUCIONES EDUCATIVAS (20 Colegios)
        // ==========================================
        $institutions = [];
        $levels = ['Inicial', 'Primaria', 'Secundaria', 'EBA', 'EBE'];
        $districts = ['Lima', 'San Borja', 'Miraflores', 'Surco', 'La Victoria'];

        for ($i = 1; $i <= 20; $i++) {
            $institutions[] = Institution::create([
                'name' => 'IE ' . (1000 + $i) . ' ' . fake()->lastName() . ' School',
                'modular_code' => 'MOD-' . (10000 + $i),
                'level' => $levels[array_rand($levels)],
                'region' => 'Lima Metropolitana',
                'province' => 'Lima',
                'district' => $districts[array_rand($districts)],
                'director_name' => fake()->name(),
                'status' => 'active'
            ]);
        }

        // ==========================================
        // 4. PROCESOS ADMINISTRATIVOS
        // ==========================================
        
        // Proceso 1: Censo (Activo)
        $procCenso = Process::create([
            'name' => 'Censo Educativo 2025',
            'description' => 'Recopilación de datos estadísticos de inicio de año.',
            'area_id' => $areaAGI->id,
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(20), // Vence en futuro
            'status' => 'open',
            'progress' => 35,
            'total_institutions' => 20,
            'assigned_institutions' => 0 // Se actualizará solo
        ]);

        // Proceso 2: Mantenimiento (Por Vencer o Vencido)
        $procMantenimiento = Process::create([
            'name' => 'Mantenimiento de Locales 2025-I',
            'description' => 'Reporte de gastos de mantenimiento preventivo.',
            'area_id' => $areaAGI->id,
            'start_date' => Carbon::now()->subMonth(),
            'end_date' => Carbon::now()->subDay(), // YA VENCIÓ AYER
            'status' => 'in_progress',
            'progress' => 80,
            'total_institutions' => 20,
            'assigned_institutions' => 0
        ]);

        // Proceso 3: Plan Anual (Futuro)
        $procPAT = Process::create([
            'name' => 'Plan Anual de Trabajo (PAT) 2025',
            'description' => 'Entrega del instrumento de gestión anual.',
            'area_id' => $areaDGP->id,
            'start_date' => Carbon::now()->addDays(5),
            'end_date' => Carbon::now()->addMonth(),
            'status' => 'pending', // Aún no inicia
            'progress' => 0,
            'total_institutions' => 20,
            'assigned_institutions' => 0
        ]);

        // ==========================================
        // 5. ASIGNACIONES (Pivote Institution <-> Process)
        // ==========================================
        
        // A. Asignar el "Censo" a 15 colegios
        foreach (array_slice($institutions, 0, 15) as $index => $inst) {
            // Algunos asignados, otros pendientes
            $isAssigned = $index < 10; // 10 asignados, 5 sin asignar
            $specialist = $isAssigned ? $specialists[array_rand($specialists)] : null;
            $status = 'pending'; // Estado del informe del colegio

            if ($isAssigned) {
                // Aleatoriamente algunos ya completaron o están en progreso
                $rand = rand(1, 10);
                if ($rand > 8) $status = 'completed';
                elseif ($rand > 5) $status = 'in_progress';
                else $status = 'assigned'; // Solo asignado, aun no envía
            }

            Assignment::create([
                'process_id' => $procCenso->id,
                'institution_id' => $inst->id,
                'user_id' => $specialist ? $specialist->id : null,
                'status' => $isAssigned ? $status : 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // B. Asignar "Mantenimiento" (Vencido) a 10 colegios
        // Esto generará las alertas rojas en el dashboard
        foreach (array_slice($institutions, 5, 10) as $index => $inst) {
            Assignment::create([
                'process_id' => $procMantenimiento->id,
                'institution_id' => $inst->id,
                'user_id' => $specialists[array_rand($specialists)]->id, // Todos tienen responsable
                'status' => 'pending', // Pendiente y vencido (Rojo)
                'created_at' => now()->subMonth(),
                'updated_at' => now()->subDays(2),
            ]);
        }

        // ==========================================
        // 6. ESTUDIANTES Y NOTAS
        // ==========================================
        
        // Crear 10 estudiantes
        for ($i = 1; $i <= 10; $i++) {
            $student = User::create([
                'name' => 'Estudiante ' . fake()->firstName(),
                'email' => 'estudiante'.$i.'@sige.pe',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
                'institution_id' => $institutions[0]->id, // Todos en el primer colegio
            ]);

            // Notas para el estudiante
            $courses = ['Matemática', 'Comunicación', 'Ciencia y Tecnología', 'Historia'];
            foreach ($courses as $course) {
                AcademicRecord::create([
                    'user_id' => $student->id,
                    'institution_id' => $institutions[0]->id,
                    'course' => $course,
                    'period' => '2025 - Trimestre 1',
                    'score' => rand(10, 20), // Nota aleatoria
                    'attendance' => rand(70, 100),
                    'grade_level' => '5to Secundaria',
                    'status' => 'approved'
                ]);
            }
        }

        // ==========================================
        // 7. CONFIGURACIONES GLOBALES (Settings)
        // ==========================================
        DB::table('settings')->insertOrIgnore([
            ['key' => 'app_name', 'value' => 'SIGE Admin 2025', 'type' => 'string', 'group' => 'general', 'label' => 'Nombre del Sistema'],
            ['key' => 'academic_year', 'value' => '2025', 'type' => 'string', 'group' => 'general', 'label' => 'Año Académico Actual'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'system', 'label' => 'Modo Mantenimiento'],
            ['key' => 'notifications_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'mail', 'label' => 'Habilitar Notificaciones por Correo'],
        ]);
    }
}