<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\FormReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    // 1. DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2. PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 3. PROCESOS (Orden importante)
    // 3.1 Rutas personalizadas para el menú (Activos / Archivo)
    Route::get('/procesos/activos', [ProcessController::class, 'index'])->name('processes.active');
    Route::get('/procesos/archivo', [ProcessController::class, 'archived'])->name('processes.archived');

    // 3.2 Rutas CRUD estándar (Crear, Guardar, Editar, Eliminar)
    // Esto genera automáticamente: processes.create, processes.store, processes.edit, etc.
    Route::resource('procesos', ProcessController::class)->names('processes');

    // 4. INFORMES
    Route::prefix('informes')->name('reports.')->group(function () {
        Route::get('/pendientes', [ReportController::class, 'grade'])->name('pending');
        Route::get('/todos', [ReportController::class, 'download'])->name('all');
        Route::get('/asignacion', function () {
            return view('dashboard');
        })->name('assignment');
    });

    // 5. USUARIOS
    Route::resource('usuarios', UserController::class)->names('users');

    // 6. CONFIGURACIÓN
    Route::get('/configuracion', [SettingController::class, 'index'])->name('settings.index');

    // 7. GESTIÓN (Otros)
    Route::prefix('gestionar')->name('manage.')->group(function () {
        Route::resource('instituciones', InstitutionController::class)->names('institutions');
        Route::resource('areas', AreaController::class)->names('areas');
        Route::get('/administradores', [AdminUserController::class, 'index'])->name('admins.index');
        Route::get('/informes', function () {
            return view('manage.reports.index');
        })->name('reports.index');
    });

    // 8. AVANCE ACADÉMICO
    Route::get('/avances/consultar', [AcademicController::class, 'consult'])->name('academic.consult');
    Route::get('/avances/gestionar', [AcademicController::class, 'manage'])->name('academic.manage');
    Route::post('/avances/guardar', [AcademicController::class, 'store'])->name('academic.store');

    // 9. REPORTE DE FORMULARIOS
    Route::prefix('reportes/formularios')->name('reports.forms.')->group(function () {
        Route::get('/eficiencia', [FormReportController::class, 'efficiency'])->name('efficiency');
        Route::get('/primeros-puestos', [FormReportController::class, 'topStudents'])->name('top-students');
        Route::get('/horas-anuales', [FormReportController::class, 'annualHours'])->name('annual-hours');
    });

    // 10. REPORTE DE INFORMES (Rutas extra del diseño anterior, por compatibilidad)
    Route::prefix('reportes/informes')->name('reports.info.')->group(function () {
        Route::get('/descargar', [ReportController::class, 'download'])->name('download');
        Route::get('/calificar', [ReportController::class, 'grade'])->name('grade');
        Route::get('/consolidado', [ReportController::class, 'consolidated'])->name('consolidated');
        Route::get('/usuario', [ReportController::class, 'byUser'])->name('by-user');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 4. INFORMES
    Route::prefix('informes')->name('reports.')->group(function() {
        Route::get('/pendientes', [ReportController::class, 'grade'])->name('pending');
        Route::get('/todos', [ReportController::class, 'download'])->name('all');
        
        // Rutas de Asignación
        Route::get('/asignacion', [ReportController::class, 'assignment'])->name('assignment');
        Route::patch('/asignacion/{process}', [ReportController::class, 'updateAssignment'])->name('assign.update');
    });

    // 6. CONFIGURACIÓN
    Route::get('/configuracion', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/configuracion', [SettingController::class, 'update'])->name('settings.update');

    Route::post('/asignacion/guardar', [ReportController::class, 'storeAssignment'])->name('reports.assign.store');
});

require __DIR__ . '/auth.php';
