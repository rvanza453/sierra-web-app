<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rpl_application_id')->constrained('rpl_applications')->cascadeOnDelete();
            $table->string('year', 10);
            $table->text('title');
            $table->string('organizer');
            $table->string('duration', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_trainings');
    }
};
