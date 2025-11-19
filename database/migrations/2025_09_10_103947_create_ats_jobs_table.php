<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ats_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('position_type', ['full-time', 'part-time']);
            $table->string('location');
            $table->longText('description');
            $table->boolean('is_fresher')->default(true);
            $table->integer('experience_start')->nullable();
            $table->integer('experience_end')->nullable();
            $table->json('preferred_skills')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_jobs');
    }
};
