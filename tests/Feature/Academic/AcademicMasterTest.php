<?php

namespace Tests\Feature\Academic;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicMasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_manage_academic_master(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($mahasiswa)->get('/admin/academic/universities')->assertForbidden();
        $this->actingAs($mahasiswa)->get('/admin/academic/faculties')->assertForbidden();
        $this->actingAs($mahasiswa)->get('/admin/academic/study-programs')->assertForbidden();
    }

    public function test_admin_can_crud_university(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post('/admin/academic/universities', [
            'code' => 'UTM',
            'name' => 'Universitas Trunojoyo Madura',
            'is_active' => true,
        ])->assertRedirect('/admin/academic/universities');

        $this->assertDatabaseHas('universities', [
            'code' => 'UTM',
            'name' => 'Universitas Trunojoyo Madura',
        ]);

        $id = \App\Modules\Academic\Models\University::where('code', 'UTM')->first()->id;

        $this->actingAs($admin)->put("/admin/academic/universities/{$id}", [
            'code' => 'UTM',
            'name' => 'Universitas Trunojoyo Madura (Updated)',
            'is_active' => true,
        ])->assertRedirect('/admin/academic/universities');

        $this->assertDatabaseHas('universities', [
            'id' => $id,
            'name' => 'Universitas Trunojoyo Madura (Updated)',
        ]);

        $this->actingAs($admin)->patch("/admin/academic/universities/{$id}/toggle-status")
            ->assertRedirect('/admin/academic/universities');

        $this->assertDatabaseHas('universities', ['id' => $id, 'is_active' => false]);
    }

    public function test_admin_can_crud_faculty_and_study_program(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $university = \App\Modules\Academic\Models\University::create([
            'code' => 'UTM',
            'name' => 'Universitas Trunojoyo Madura',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post('/admin/academic/faculties', [
            'university_id' => $university->id,
            'code' => 'FT',
            'name' => 'Fakultas Teknik',
            'is_active' => true,
        ])->assertRedirect('/admin/academic/faculties');

        $faculty = \App\Modules\Academic\Models\Faculty::where('code', 'FT')->first();
        $this->assertNotNull($faculty);

        $this->actingAs($admin)->post('/admin/academic/study-programs', [
            'faculty_id' => $faculty->id,
            'code' => 'IF',
            'name' => 'Teknik Informatika',
            'degree' => 'S1',
            'is_active' => true,
        ])->assertRedirect('/admin/academic/study-programs');

        $this->assertDatabaseHas('study_programs', [
            'faculty_id' => $faculty->id,
            'code' => 'IF',
            'name' => 'Teknik Informatika',
            'degree' => 'S1',
        ]);
    }
}
