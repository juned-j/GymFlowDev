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
        Schema::create('social_accounts', function (Blueprint $Blueprint) {
            // 1. Primary Key matching BigInt autoincrement
            $Blueprint->id(); 
            
            // 2. Foreign Key column matching your users table ID type
            $Blueprint->unsignedBigInteger('user_id'); 
            
            // 3. Provider details (e.g., 'google', 'facebook')
            $Blueprint->string('provider');
            $Blueprint->string('provider_id');
            
            // 4. Timestamps (Highly recommended for auditing production SaaS data)
            $Blueprint->timestamps();

            // 5. Foreign Key Constraint mapping
            $Blueprint->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // 6. Multi-column Unique Index constraint
            $Blueprint->unique(['provider', 'provider_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};