<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rpl_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rpl_application_id')->constrained('rpl_applications')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('assessor_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('score_v', 5, 2);
            $table->decimal('score_a', 5, 2);
            $table->decimal('score_t', 5, 2);
            $table->decimal('score_m', 5, 2);
            $table->decimal('final_score', 5, 2);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['rpl_application_id', 'course_id', 'assessor_id'], 'rpl_assess_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rpl_assessments');
    }
};
