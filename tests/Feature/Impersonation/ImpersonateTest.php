<?php

namespace Tests\Feature\Impersonation;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpersonateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_prodi_can_impersonate_student_and_stop(): void
    {
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO]);

        $this->actingAs($adminProdi)
            ->post("/admin/impersonate/{$student->id}")
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($student);

        $this->post('/admin/impersonate/leave')
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($adminProdi);
    }

    public function test_mahasiswa_cannot_impersonate(): void
    {
        $student1 = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $student2 = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($student1)
            ->post("/admin/impersonate/{$student2->id}")
            ->assertForbidden();
    }
}
