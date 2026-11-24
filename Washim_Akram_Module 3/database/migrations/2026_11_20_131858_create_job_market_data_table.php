<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_market_data', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subfield_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('industry');
            $table->string('job_role')->nullable();
            $table->text('description')->nullable();
            $table->string('demand_level')->nullable();
            $table->string('average_salary')->nullable();
            $table->string('experience_level')->nullable();
            $table->string('location')->nullable();
            $table->string('data_year', 4)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_market_data');
    }
};
