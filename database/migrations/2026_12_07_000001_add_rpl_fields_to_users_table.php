<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('mahasiswa')->after('password');
            $table->string('student_type', 20)->nullable()->after('role');
            $table->string('nip_nim', 50)->nullable()->after('student_type');
            $table->string('phone', 30)->nullable()->after('nip_nim');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'student_type', 'nip_nim', 'phone', 'is_active']);
        });
    }
};
