<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rpl_application_id')->constrained('rpl_applications')->cascadeOnDelete();
            $table->string('institution');
            $table->string('period', 100);
            $table->string('position');
            $table->text('main_duties');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_work_experiences');
    }
};
