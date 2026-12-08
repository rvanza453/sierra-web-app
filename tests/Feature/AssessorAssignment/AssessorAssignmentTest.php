<?php

namespace Tests\Feature\AssessorAssignment;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessorAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_prodi_can_assign_multiple_assessors_to_student(): void
    {
        $adminProdi = User::factory()->create(['role' => User::ROLE_ADMIN_PRODI]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'student_type' => User::STUDENT_TYPE_EPORTO]);
        $assessor1 = User::factory()->create(['role' => User::ROLE_ASSESSOR]);
        $assessor2 = User::factory()->create(['role' => User::ROLE_ASSESSOR]);

        $this->actingAs($adminProdi)->post('/admin/assessor-assignments', [
            'student_id' => $student->id,
            'assessor_ids' => [$assessor1->id, $assessor2->id],
        ])->assertRedirect('/admin/assessor-assignments');

        $this->assertDatabaseHas('assessor_student_assignments', [
            'student_id' => $student->id,
            'assessor_id' => $assessor1->id,
        ]);
        $this->assertDatabaseHas('assessor_student_assignments', [
            'student_id' => $student->id,
            'assessor_id' => $assessor2->id,
        ]);
    }
}
