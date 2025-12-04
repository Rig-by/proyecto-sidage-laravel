<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('academic_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // El estudiante
        $table->foreignId('institution_id')->constrained(); // Su colegio

        $table->string('course');        // Ej: Matemática
        $table->string('period');        // Ej: 2024-T3
        $table->decimal('score', 5, 2);  // Nota (0-20)
        $table->integer('attendance');   // Asistencia % (0-100)
        $table->string('grade_level');   // Ej: 5to Secundaria
        $table->string('status')->default('regular'); // Aprobado/Regular/Destacado (se puede calcular)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_records');
    }
};
