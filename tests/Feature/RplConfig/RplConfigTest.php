<?php

namespace Tests\Feature\RplConfig;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RplConfigTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_rpl_config(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $response = $this->actingAs($mahasiswa)->get('/admin/config');

        $response->assertForbidden();
    }

    public function test_admin_can_view_rpl_config_and_unified_schedule(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->get('/admin/config');

        $response->assertStatus(200);
        $response->assertSee('Master Config & Jadwal Terpadu');
    }

    public function test_admin_can_update_upload_config_and_unified_schedule(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $payload = [
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
            'evidence_start_at' => '2026-08-01 08:00:00',
            'evidence_end_at' => '2026-08-15 23:59:00',
            'assessment_start_at' => '2026-08-16 08:00:00',
            'assessment_end_at' => '2026-08-25 23:59:00',
            'publish_reminder_at' => '2026-08-27 17:00:00',
            'appeal_start_at' => '2026-08-28 08:00:00',
            'appeal_end_at' => '2026-09-02 23:59:00',
        ];

        $response = $this->actingAs($admin)->put('/admin/config', $payload);

        $response->assertRedirect('/admin/config');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('rpl_configs', [
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
        ]);
    }

    public function test_evidence_end_must_be_after_evidence_start(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->put('/admin/config', [
            'max_upload_mb' => 3,
            'allow_drive_link' => true,
            'evidence_start_at' => '2026-08-15 08:00:00',
            'evidence_end_at' => '2026-08-10 23:59:00',
        ]);

        $response->assertSessionHasErrors('evidence_end_at');
    }
}
