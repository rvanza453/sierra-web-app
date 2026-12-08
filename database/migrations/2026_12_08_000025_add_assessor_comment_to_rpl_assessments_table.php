<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rpl_assessments', function (Blueprint $table) {
            $table->text('assessor_comment')->nullable()->after('final_score');
        });
    }

    public function down(): void
    {
        Schema::table('rpl_assessments', function (Blueprint $table) {
            $table->dropColumn('assessor_comment');
        });
    }
};
