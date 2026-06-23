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
       Schema::table('workout_plans', function (Blueprint $table) {
            // Adds the nullable creator tracking field after the difficulty setting
            $table->foreignId('created_by_user_id')
                  ->nullable()
                  ->after('difficulty')
                  ->constrained('users')
                  ->noActionOnDelete()
                  ->noActionOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workout_plans', function (Blueprint $table) {
            // Drop foreign key constraints and columns safely
            $table->dropForeign(['created_by_user_id']);
            $table->dropColumn('created_by_user_id');
        });
    }
};
