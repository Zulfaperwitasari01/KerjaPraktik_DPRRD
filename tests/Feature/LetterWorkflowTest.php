<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterWorkflowTest extends TestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::first() ?? User::create([
            'name' => 'Administrator',
            'email' => 'admin@narasi.com',
            'password' => bcrypt('admin123456')
        ]);
    }

    public function test_can_fetch_letter_options_and_division_hierarchy()
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/letters/options');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['divisions', 'profile', 'templates', 'users']
            ]);

        $divisionResponse = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/letters/hierarchy/' . urlencode('Sub Bagian Umum dan Kepegawaian'));

        $divisionResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'division' => 'Sub Bagian Umum dan Kepegawaian'
            ]);

        $hierarchy = $divisionResponse->json('hierarchy');
        $this->assertCount(4, $hierarchy);
        $this->assertEquals('konseptor', $hierarchy[0]['role_type']);
        $this->assertEquals('penandatangan', $hierarchy[3]['role_type']);
    }

    public function test_can_create_letter_and_process_approval_chain()
    {
        $payload = [
            'letter_number' => '005/999/Setwan/XI/2026',
            'classification_code' => '005',
            'letter_type' => 'undangan',
            'title' => 'Rapat Paripurna DPRD Kota Yogyakarta',
            'letter_date' => '2026-11-20',
            'urgency' => 'Penting',
            'attachment' => '1 Berkas',
            'recipient' => 'Yth. Seluruh Anggota DPRD Kota Yogyakarta',
            'recipient_address' => 'di Yogyakarta',
            'division' => 'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
            'signatory_title' => 'Sekretaris DPRD Kota Yogyakarta',
            'signatory_name' => 'H. Basuki Hari Saksono, S.H.',
            'opening' => 'Dengan hormat,',
            'content' => 'Mengharap kehadiran dalam rapat paripurna.',
            'closing' => 'Demikian disampaikan.',
            'kop_type' => 'default',
            'status' => 'menunggu_acc'
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/letters', $payload);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $letterId = $response->json('data.id');
        $letter = Letter::with('approvals')->find($letterId);

        $this->assertNotNull($letter);
        $this->assertEquals(2, $letter->current_step);
        $this->assertEquals('menunggu_acc', $letter->status);
        $this->assertCount(4, $letter->approvals);

        // Step 1 should be approved (Creator)
        $this->assertEquals('approved', $letter->approvals[0]->status);

        // Step 2 Approval (Verifikator 1)
        $approveResponse2 = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/letters/{$letterId}/approve", [
                'notes' => 'ACC Tahap 2 Kasubag.'
            ]);
        $approveResponse2->assertStatus(200);

        $letter->refresh();
        $this->assertEquals(3, $letter->current_step);

        // Step 3 Approval (Verifikator 2)
        $approveResponse3 = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/letters/{$letterId}/approve", [
                'notes' => 'ACC Tahap 3 Kabag.'
            ]);
        $approveResponse3->assertStatus(200);

        $letter->refresh();
        $this->assertEquals(4, $letter->current_step);

        // Step 4 Approval (Final Penandatangan / Sekwan)
        $approveResponse4 = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/letters/{$letterId}/approve", [
                'notes' => 'Selesai dan disetujui penuh oleh Sekwan.'
            ]);
        $approveResponse4->assertStatus(200);

        $letter->refresh();
        $this->assertEquals('disetujui', $letter->status);
        $this->assertNotNull($letter->approved_at);

        // One-Click Archive Conversion
        $archiveResponse = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/letters/{$letterId}/archive");

        $archiveResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $letter->refresh();
        $this->assertEquals('diarsipkan', $letter->status);
        $this->assertNotNull($letter->archive_id);
    }
}
