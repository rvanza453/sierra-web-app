<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('is_active');
            $table->index('student_type');
            $table->index('nip_nim');
            $table->index(['role', 'is_active']);
            $table->index(['faculty_id', 'study_program_id']);
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->index('is_active');
        });

        Schema::table('faculties', function (Blueprint $table) {
            $table->index('university_id');
            $table->index('is_active');
        });

        Schema::table('study_programs', function (Blueprint $table) {
            $table->index('faculty_id');
            $table->index('is_active');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->index('study_program_id');
            $table->index('is_active');
        });

        Schema::table('cpmks', function (Blueprint $table) {
            $table->index('course_id');
            $table->index('is_active');
            $table->index(['course_id', 'code']);
        });

        Schema::table('assessor_student_assignments', function (Blueprint $table) {
            $table->index('assessor_id');
        });

        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->index('status');
            $table->index('submitted_at');
            $table->index('published_at');
            $table->index(['status', 'submitted_at']);
        });

        Schema::table('rpl_application_courses', function (Blueprint $table) {
            $table->index('course_id');
            $table->index(['rpl_application_id', 'is_applying']);
        });

        Schema::table('rpl_evidences', function (Blueprint $table) {
            $table->index('course_id');
            $table->index(['rpl_application_id', 'course_id']);
        });

        Schema::table('rpl_assessments', function (Blueprint $table) {
            $table->index('assessor_id');
            $table->index('course_id');
            $table->index(['rpl_application_id', 'assessor_id', 'submitted_at'], 'rpl_assess_app_assessor_sub_idx');
        });

        Schema::table('rpl_final_grades', function (Blueprint $table) {
            $table->index('course_id');
        });

        Schema::table('rpl_appeals', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('course_id');
            $table->index('status');
            $table->index(['rpl_application_id', 'course_id', 'status'], 'rpl_appeals_app_course_status_idx');
        });

        foreach ([
            'student_educations',
            'student_trainings',
            'student_seminars',
            'student_awards',
            'student_organizations',
            'student_work_experiences',
        ] as $cvTable) {
            Schema::table($cvTable, function (Blueprint $table) {
                $table->index('rpl_application_id');
            });
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('created_at');
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['subject_type', 'subject_id']);
        });

        foreach ([
            'student_educations',
            'student_trainings',
            'student_seminars',
            'student_awards',
            'student_organizations',
            'student_work_experiences',
        ] as $cvTable) {
            Schema::table($cvTable, function (Blueprint $table) {
                $table->dropIndex(['rpl_application_id']);
            });
        }

        Schema::table('rpl_appeals', function (Blueprint $table) {
            $table->dropIndex('rpl_appeals_app_course_status_idx');
            $table->dropIndex(['status']);
            $table->dropIndex(['course_id']);
            $table->dropIndex(['student_id']);
        });

        Schema::table('rpl_final_grades', function (Blueprint $table) {
            $table->dropIndex(['course_id']);
        });

        Schema::table('rpl_assessments', function (Blueprint $table) {
            $table->dropIndex('rpl_assess_app_assessor_sub_idx');
            $table->dropIndex(['course_id']);
            $table->dropIndex(['assessor_id']);
        });

        Schema::table('rpl_evidences', function (Blueprint $table) {
            $table->dropIndex(['rpl_application_id', 'course_id']);
            $table->dropIndex(['course_id']);
        });

        Schema::table('rpl_application_courses', function (Blueprint $table) {
            $table->dropIndex(['rpl_application_id', 'is_applying']);
            $table->dropIndex(['course_id']);
        });

        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->dropIndex(['status', 'submitted_at']);
            $table->dropIndex(['published_at']);
            $table->dropIndex(['submitted_at']);
            $table->dropIndex(['status']);
        });

        Schema::table('assessor_student_assignments', function (Blueprint $table) {
            $table->dropIndex(['assessor_id']);
        });

        Schema::table('cpmks', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'code']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['course_id']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['study_program_id']);
        });

        Schema::table('study_programs', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['faculty_id']);
        });

        Schema::table('faculties', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['university_id']);
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['faculty_id', 'study_program_id']);
            $table->dropIndex(['role', 'is_active']);
            $table->dropIndex(['nip_nim']);
            $table->dropIndex(['student_type']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['role']);
        });
    }
};
