<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer
            $table->string('group')->default('general'); // general, system, mail
            $table->string('label')->nullable();
            $table->timestamps();
        });

        // Insertar valores por defecto
        DB::table('settings')->insert([
            ['key' => 'app_name', 'value' => 'SIGE Admin', 'type' => 'string', 'group' => 'general', 'label' => 'Nombre del Sistema'],
            ['key' => 'academic_year', 'value' => date('Y'), 'type' => 'string', 'group' => 'general', 'label' => 'Año Académico Actual'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'system', 'label' => 'Modo Mantenimiento'],
            ['key' => 'notifications_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'mail', 'label' => 'Habilitar Notificaciones por Correo'],
            ['key' => 'support_email', 'value' => 'soporte@sige.com', 'type' => 'string', 'group' => 'general', 'label' => 'Correo de Soporte'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};