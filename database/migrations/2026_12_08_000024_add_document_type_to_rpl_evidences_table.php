<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rpl_evidences', function (Blueprint $table) {
            $table->string('document_type', 60)->default('Dokumen')->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('rpl_evidences', function (Blueprint $table) {
            $table->dropColumn('document_type');
        });
    }
};
