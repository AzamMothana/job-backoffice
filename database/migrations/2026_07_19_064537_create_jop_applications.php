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
        Schema::create('jop_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->float('aiGenratedScore', 2)->default(0);
            $table->longText('aiGeneratedFeedback')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            //relationships 
            $table->uuid('jopVacancyId');
            $table->foreign('jopVacancyId')->references('id')->on('jop_vacancies')->onDelete('restrict');

            $table->uuid('userId');
            $table->foreign('userId')->references('id')->on('users')->onDelete('restrict');
            
            $table->uuid('resumeId');
            $table->foreign('resumeId')->references('id')->on('resumes')->onDelete('restrict');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jop_applications', function (Blueprint $table) {
            //
        });
    }
};
