<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rpl_application_id')->constrained('rpl_applications')->cascadeOnDelete();
            $table->string('school_name');
            $table->string('graduation_year', 10);
            $table->string('major');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_educations');
    }
};
