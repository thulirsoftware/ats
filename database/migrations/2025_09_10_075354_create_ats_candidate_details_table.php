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
        Schema::create('ats_candidate_details', function (Blueprint $table) {
            $table->id();
                
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->date('date_of_birth');
            $table->text('address');
            $table->enum('gender', ['male', 'female', 'others']);
            $table->string('resume');
            $table->string('linkedin_profile')->nullable();
            $table->text('skills')->nullable();
            $table->enum('stage', [
                'applied',
                'review',
                'questionnaire',
                'interview',
                'offer',
                'disqualified'
            ])->default('applied');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_candidate_details');
    }
};
