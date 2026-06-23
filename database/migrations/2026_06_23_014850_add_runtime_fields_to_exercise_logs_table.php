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
       Schema::table('exercise_logs', function (Blueprint $table) {
            // Adds volume (Float) with a default value matching your Prisma Schema
            $table->float('volume')->default(0)->after('reps');
            
            // Adds runtime state handler (e.g., 'completed', 'skipped')
            $table->string('status', 50)->default('completed')->after('is_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('exercise_logs', function (Blueprint $table) {
            $table->dropColumn(['volume', 'is_completed', 'status', 'notes']);
        });
    }
};
