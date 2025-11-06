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
        Schema::table('users', function (Blueprint $table) {
            // Add resume-related fields to users table
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->text('objective')->nullable();
            $table->json('education')->nullable();
            $table->json('achievements')->nullable();
            $table->json('technical_skills')->nullable();
            $table->json('personal_skills')->nullable();
            $table->string('profile_image')->default('default-profile.jpg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'location',
                'objective',
                'education',
                'achievements',
                'technical_skills',
                'personal_skills',
                'profile_image',
            ]);
        });
    }
};
