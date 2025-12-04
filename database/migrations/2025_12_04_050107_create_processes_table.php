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
    Schema::create('processes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->foreignId('area_id')->nullable()->constrained('areas');
        $table->foreignId('institution_id')->nullable()->constrained('institutions');
        $table->foreignId('responsible_id')->nullable()->constrained('users');
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->enum('status', ['open', 'in_progress', 'completed', 'pending'])->default('open');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processes');
    }
};
