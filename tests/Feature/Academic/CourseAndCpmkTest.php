<?php

namespace Tests\Feature\Academic;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAndCpmkTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_courses_and_cpmks(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $univ = University::create(['code' => 'UTM', 'name' => 'UTM', 'is_active' => true]);
        $fac = Faculty::create(['university_id' => $univ->id, 'code' => 'FT', 'name' => 'Teknik', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $fac->id, 'code' => 'IF', 'name' => 'Informatika', 'degree' => 'S1', 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/academic/courses', [
            'study_program_id' => $prodi->id,
            'code' => 'IF101',
            'name' => 'Matematika Diskrit',
            'credits' => 3,
            'is_active' => true,
        ])->assertRedirect('/admin/academic/courses');

        $course = Course::where('code', 'IF101')->first();
        $this->assertNotNull($course);

        $this->actingAs($admin)->post('/admin/academic/cpmks', [
            'course_id' => $course->id,
            'code' => 'CPMK-1',
            'description' => 'Mampu memahami logika proposisional',
        ])->assertRedirect('/admin/academic/cpmks');

        $this->assertDatabaseHas('cpmks', [
            'course_id' => $course->id,
            'code' => 'CPMK-1',
        ]);
    }
}
