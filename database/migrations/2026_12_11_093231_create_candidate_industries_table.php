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
        Schema::create('candidate_industries', function (Blueprint $table) {
            $table->foreignId('candidate_id')
                ->constrained('candidates')
                ->cascadeOnDelete();

            // Thay unsignedInteger bằng đúng kiểu khớp với industries.id ở Bước 1
            $table->unsignedInteger('industry_id');
            $table->foreign('industry_id')
                ->references('id')
                ->on('industries')
                ->cascadeOnDelete();

            $table->primary(['candidate_id', 'industry_id']);
            $table->index('industry_id', 'idx_candidate_industries_industry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_industries');
    }
};