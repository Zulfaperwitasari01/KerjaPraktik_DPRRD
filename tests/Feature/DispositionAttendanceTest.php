<?php

namespace Tests\Feature;

use App\Models\Archive;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DispositionAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipient_can_confirm_attendance_with_a_photo(): void
    {
        Storage::fake('private');

        $admin = $this->userWithRole('admin');
        $staff = $this->userWithRole('staff');
        $otherStaff = $this->userWithRole('staff');
        $archive = Archive::create([
            'archive_number' => 'ARS/001/2026',
            'title' => 'Rapat koordinasi',
            'description' => 'Undangan rapat',
            'file_path' => 'archives/undangan.pdf',
            'archive_date' => '2026-11-10',
            'category_id' => Category::create(['name' => 'Surat'])->id,
            'division' => 'Administrasi Umum',
            'status' => 'aktif',
            'user_id' => $admin->id
        ]);

        $this->actingAs($admin)
            ->postJson('/api/dispositions', [
                'archive_id' => $archive->id,
                'recipient_user_id' => $staff->id,
                'description' => 'Harap hadir dalam rapat.',
                'disposition_date' => '2026-11-12'
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.recipient_user_id', $staff->id);

        $dispositionId = \App\Models\Disposition::firstOrFail()->id;

        $this->actingAs($otherStaff)
            ->postJson("/api/dispositions/{$dispositionId}/attendance", [
                'photo' => UploadedFile::fake()->image('proof.jpg'),
                'minutes' => UploadedFile::fake()->create('notulensi.pdf', 100, 'application/pdf')
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->postJson("/api/dispositions/{$dispositionId}/attendance", [
                'photo' => UploadedFile::fake()->image('proof.jpg'),
                'minutes' => UploadedFile::fake()->create('notulensi.pdf', 100, 'application/pdf')
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'hadir')
            ->assertJsonPath('data.recipient_user_id', $staff->id);

        $disposition = \App\Models\Disposition::firstOrFail();
        $this->assertNotNull($disposition->attended_at);
        Storage::disk('private')->assertExists($disposition->attendance_photo_path);
        Storage::disk('private')->assertExists($disposition->minutes_path);

        $this->actingAs($staff)
            ->get("/api/dispositions/{$dispositionId}/minutes")
            ->assertOk();

        $this->actingAs($staff)
            ->get("/api/dispositions/{$dispositionId}/attendance-photo")
            ->assertOk();

        $this->actingAs($otherStaff)
            ->get("/api/dispositions/{$dispositionId}/attendance-photo")
            ->assertForbidden();

        $this->actingAs($staff)
            ->postJson("/api/dispositions/{$dispositionId}/attendance", [
                'photo' => UploadedFile::fake()->image('second-proof.jpg'),
                'minutes' => UploadedFile::fake()->create('notulensi-kedua.pdf', 100, 'application/pdf')
            ])
            ->assertForbidden();
    }

    public function test_only_admin_can_delete_disposition_and_related_files(): void
    {
        Storage::fake('private');

        $admin = $this->userWithRole('admin');
        $creator = $this->userWithRole('staff');
        $recipient = $this->userWithRole('staff');
        $archive = Archive::create([
            'archive_number' => 'ARS/DEL/2026',
            'title' => 'Arsip untuk uji hapus disposisi',
            'description' => 'Arsip pengujian',
            'file_path' => 'archives/test.pdf',
            'archive_date' => '2026-11-10',
            'category_id' => Category::create(['name' => 'Surat Uji'])->id,
            'division' => 'Administrasi Umum',
            'status' => 'aktif',
            'user_id' => $admin->id
        ]);

        $photoPath = 'disposition-attendance/test.jpg';
        $minutesPath = 'disposition-minutes/test.pdf';
        Storage::disk('private')->put($photoPath, 'photo');
        Storage::disk('private')->put($minutesPath, 'minutes');

        $disposition = \App\Models\Disposition::create([
            'archive_id' => $archive->id,
            'user_id' => $creator->id,
            'recipient_user_id' => $recipient->id,
            'description' => 'Instruksi uji hapus',
            'disposition_date' => '2026-11-12',
            'status' => 'hadir',
            'attendance_photo_path' => $photoPath,
            'minutes_path' => $minutesPath,
            'attended_at' => now()
        ]);

        $this->actingAs($creator)
            ->deleteJson("/api/dispositions/{$disposition->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('dispositions', ['id' => $disposition->id]);

        $this->actingAs($admin)
            ->deleteJson("/api/dispositions/{$disposition->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('dispositions', ['id' => $disposition->id]);
        Storage::disk('private')->assertMissing($photoPath);
        Storage::disk('private')->assertMissing($minutesPath);
    }

    private function userWithRole(string $roleName): User
    {
        $role = Role::findOrCreate($roleName, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
