<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rpl_final_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rpl_application_id')->constrained('rpl_applications')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->decimal('final_score', 5, 2);
            $table->foreignId('override_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['rpl_application_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rpl_final_grades');
    }
};
