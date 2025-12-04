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
    Schema::table('processes', function (Blueprint $table) {
        
        // 1. Objectives
        if (!Schema::hasColumn('processes', 'objectives')) {
            $table->json('objectives')->nullable();
        }

        // 2. Required Documents
        if (!Schema::hasColumn('processes', 'required_documents')) {
            $table->json('required_documents')->nullable();
        }

        // 3. Total Institutions
        if (!Schema::hasColumn('processes', 'total_institutions')) {
            $table->integer('total_institutions')->default(0);
        }

        // 4. Assigned Institutions
        if (!Schema::hasColumn('processes', 'assigned_institutions')) {
            $table->integer('assigned_institutions')->default(0);
        }
        
        // 5. Progress
        if (!Schema::hasColumn('processes', 'progress')) {
            $table->integer('progress')->default(0);
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('processes', function (Blueprint $table) {
            //
        });
    }
};
