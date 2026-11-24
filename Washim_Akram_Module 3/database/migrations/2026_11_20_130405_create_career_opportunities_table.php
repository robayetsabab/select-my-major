<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_opportunities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subfield_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('job_title');
            $table->string('company')->nullable();
            $table->text('description')->nullable();
            $table->text('required_skills')->nullable();
            $table->string('job_type')->nullable();
            $table->string('experience_level')->nullable();
            $table->string('salary_range')->nullable();
            $table->string('location')->nullable();
            $table->string('application_url')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_opportunities');
    }
};