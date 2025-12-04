<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('institutions', function (Blueprint $table) {
        $table->id();
        $table->string('modular_code', 20)->unique()->nullable();
        $table->string('name');
        $table->string('level')->nullable();
        $table->string('region')->nullable();
        $table->string('province')->nullable();
        $table->string('district')->nullable();
        $table->string('director_name')->nullable();
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
