<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rpl_configs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('max_upload_mb')->default(3);
            $table->boolean('allow_drive_link')->default(true);
            $table->dateTime('evidence_start_at')->nullable();
            $table->dateTime('evidence_end_at')->nullable();
            $table->dateTime('assessment_start_at')->nullable();
            $table->dateTime('assessment_end_at')->nullable();
            $table->dateTime('publish_reminder_at')->nullable();
            $table->dateTime('appeal_start_at')->nullable();
            $table->dateTime('appeal_end_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rpl_configs');
    }
};
