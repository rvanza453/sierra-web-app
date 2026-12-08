<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rpl_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name')->nullable();
            $table->string('nik', 30)->nullable();
            $table->string('address')->nullable();
            $table->string('last_education')->nullable();
            $table->string('diploma_path')->nullable();
            $table->string('diploma_drive_link')->nullable();
            $table->string('status', 30)->default('draft'); // draft, submitted, assessed, verified, published
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('is_auto_submitted')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rpl_applications');
    }
};
