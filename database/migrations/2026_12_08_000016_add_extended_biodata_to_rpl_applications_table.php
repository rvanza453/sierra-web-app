<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->string('birth_place', 100)->nullable()->after('nik');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('gender', 20)->nullable()->after('birth_date');
            $table->string('marital_status', 30)->nullable()->after('gender');
            $table->string('religion', 30)->nullable()->after('marital_status');
            $table->string('nationality', 60)->default('INDONESIA')->after('religion');
            $table->string('postal_code', 15)->nullable()->after('address');
            $table->string('phone_home', 30)->nullable()->after('postal_code');
            $table->string('phone_office', 30)->nullable()->after('phone_home');
            $table->string('phone_mobile', 30)->nullable()->after('phone_office');
            $table->string('previous_university')->nullable()->after('last_education');
            $table->string('previous_study_program')->nullable()->after('previous_university');
            $table->string('graduation_year', 10)->nullable()->after('previous_study_program');
            $table->string('work_institution')->nullable()->after('graduation_year');
            $table->string('work_position')->nullable()->after('work_institution');
            $table->string('employment_status', 40)->nullable()->after('work_position');
            $table->string('employment_status_other')->nullable()->after('employment_status');
            $table->string('work_address')->nullable()->after('employment_status_other');
            $table->string('work_phone', 30)->nullable()->after('work_address');
            $table->string('supervisor_name')->nullable()->after('work_phone');
            $table->string('supervisor_position')->nullable()->after('supervisor_name');
        });
    }

    public function down(): void
    {
        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->dropColumn([
                'birth_place', 'birth_date', 'gender', 'marital_status', 'religion',
                'nationality', 'postal_code', 'phone_home', 'phone_office', 'phone_mobile',
                'previous_university', 'previous_study_program', 'graduation_year',
                'work_institution', 'work_position', 'employment_status',
                'employment_status_other', 'work_address', 'work_phone',
                'supervisor_name', 'supervisor_position',
            ]);
        });
    }
};
