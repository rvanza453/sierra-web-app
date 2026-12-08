<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_work_experiences', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('main_duties');
            $table->string('attachment_link')->nullable()->after('attachment_path');
        });
    }

    public function down(): void
    {
        Schema::table('student_work_experiences', function (Blueprint $table) {
            $table->dropColumn(['attachment_path', 'attachment_link']);
        });
    }
};
