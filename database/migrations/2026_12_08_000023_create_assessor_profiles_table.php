<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_name_with_titles');
            $table->string('gender', 20);
            $table->string('rank_grade', 100);
            $table->string('academic_position', 100);
            $table->string('nip_nidn', 60);
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->string('phone', 30);
            $table->string('university_name')->default('Universitas Trunojoyo Madura');
            $table->string('university_address')->default('Jalan Raya Telang Po Box 2 Kamal, Bangkalan.');
            $table->string('home_address');
            $table->string('office_phone_fax', 50)->nullable();
            $table->string('last_education_field');
            $table->string('association_name')->nullable();
            $table->string('association_number', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessor_profiles');
    }
};
