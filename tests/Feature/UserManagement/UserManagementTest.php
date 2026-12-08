<?php

namespace Tests\Feature\UserManagement;

use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_users_with_roles_and_academic_unit(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Muhammad Revanza',
            'email' => 'revanza@student.trunojoyo.ac.id',
            'password' => 'secret123',
            'role' => User::ROLE_MAHASISWA,
            'student_type' => User::STUDENT_TYPE_EPORTO,
            'nip_nim' => '230411100001',
            'phone' => '081234567890',
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
            'is_active' => true,
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'revanza@student.trunojoyo.ac.id',
            'role' => 'mahasiswa',
            'student_type' => 'eporto',
            'faculty_id' => $fac->id,
            'study_program_id' => $prodi->id,
        ]);
    }
}
