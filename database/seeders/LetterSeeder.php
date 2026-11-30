<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\User;
use App\Services\DprdHierarchyService;
use Illuminate\Database\Seeder;

class LetterSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::create([
            'name' => 'Administrator',
            'email' => 'admin@narasi.com',
            'password' => bcrypt('admin123456')
        ]);

        // Sample Letter 1: Undangan Rapat Evaluasi Program (Sedang menunggu ACC Kasubag/Kabag)
        $division1 = 'Tim Kerja Perencanaan Evaluasi dan Pelaporan';
        $hierarchy1 = DprdHierarchyService::getApprovalHierarchy($division1);
        $letter1 = Letter::updateOrCreate(
            ['letter_number' => '005/104/Setwan/XI/2026'],
            [
                'classification_code' => '005',
                'letter_type' => 'undangan',
                'title' => 'Undangan Rapat Evaluasi Program dan Laporan Kinerja Sekretariat DPRD',
                'letter_date' => now()->toDateString(),
                'urgency' => 'Penting',
                'attachment' => '1 (satu) Berkas',
                'recipient' => "Yth. Para Pejabat Struktural dan Fungsional\nSekretariat DPRD Kota Yogyakarta\nDi Tempat",
                'recipient_address' => 'di Yogyakarta',
                'division' => $division1,
                'signatory_title' => 'Sekretaris DPRD Kota Yogyakarta',
                'signatory_name' => 'Antonius Bambang Agung Adrijanto, S.I.',
                'signatory_nip' => '19700815 199603 1 004',
                'opening' => 'Mengharap dengan hormat kehadiran Bapak/Ibu pada rapat koordinasi yang akan diselenggarakan pada:',
                'content' => "<table style=\"width: 100%; margin: 12px 0; border-collapse: collapse;\">
  <tr><td style=\"width: 130px; font-weight: 600; padding: 4px 0;\">Hari / Tanggal</td><td style=\"width: 20px;\">:</td><td>Rabu, 25 November 2026</td></tr>
  <tr><td style=\"font-weight: 600; padding: 4px 0;\">Waktu</td><td>:</td><td>09.30 WIB s.d. Selesai</td></tr>
  <tr><td style=\"font-weight: 600; padding: 4px 0;\">Tempat</td><td>:</td><td>Ruang Rapat Sekretariat DPRD Kota Yogyakarta<br><span style=\"color:#555;\">Jl. IPDA Tut Harsono No.43, Muja Muju, Umbulharjo, Yogyakarta</span></td></tr>
  <tr><td style=\"font-weight: 600; padding: 4px 0; vertical-align: top;\">Acara</td><td style=\"vertical-align: top;\">:</td><td>Pembahasan Evaluasi Program Kerja Triwulan IV serta Penyusunan Rencana Kinerja dan Anggaran Sekretariat DPRD Kota Yogyakarta.</td></tr>
</table>",
                'closing' => 'Mengingat pentingnya agenda pembahasan ini, dimohon kehadiran tepat pada waktunya. Atas perhatian dan kerjasamanya diucapkan terima kasih.',
                'tembusan' => "1. Ketua DPRD Kota Yogyakarta\n2. Walikota Yogyakarta\n3. Pertinggal",
                'kop_type' => 'default',
                'status' => 'menunggu_acc',
                'current_step' => 2,
                'total_steps' => count($hierarchy1),
                'user_id' => $admin->id
            ]
        );

        $letter1->approvals()->delete();
        foreach ($hierarchy1 as $step) {
            $isCreator = ($step['step_order'] === 1);
            LetterApproval::create([
                'letter_id' => $letter1->id,
                'step_order' => $step['step_order'],
                'role_type' => $step['role_type'],
                'approver_title' => $step['approver_title'],
                'approver_name' => $isCreator ? $admin->name : $step['approver_name'],
                'approver_nip' => $step['approver_nip'],
                'user_id' => $isCreator ? $admin->id : ($step['user_id'] ?? null),
                'status' => $isCreator ? 'approved' : 'pending',
                'action_date' => $isCreator ? now() : null,
                'notes' => $isCreator ? 'Konsep surat undangan rapat diajukan untuk verifikasi.' : null,
                'digital_signature' => $isCreator ? 'PARAF-DPRD-' . substr(hash('crc32b', 'seeder1'), 0, 8) : null
            ]);
        }

        // Sample Letter 2: Surat Tugas Sub Bagian Umum & Kepegawaian (Sudah Disetujui Penuh)
        $division2 = 'Sub Bagian Umum dan Kepegawaian';
        $hierarchy2 = DprdHierarchyService::getApprovalHierarchy($division2);
        $letter2 = Letter::updateOrCreate(
            ['letter_number' => '090/048/Setwan/XI/2026'],
            [
                'classification_code' => '090',
                'letter_type' => 'tugas',
                'title' => 'Surat Perintah Tugas Koordinasi Tata Usaha dan Kearsipan DPRD',
                'letter_date' => now()->subDays(2)->toDateString(),
                'urgency' => 'Biasa',
                'attachment' => '-',
                'recipient' => "Pegawai Sub Bagian Umum & Kepegawaian\nSekretariat DPRD Kota Yogyakarta",
                'recipient_address' => 'di Yogyakarta',
                'division' => $division2,
                'signatory_title' => 'Sekretaris DPRD Kota Yogyakarta',
                'signatory_name' => 'Antonius Bambang Agung Adrijanto, S.I.',
                'signatory_nip' => '19700815 199603 1 004',
                'opening' => 'Sekretaris Dewan Perwakilan Rakyat Daerah Kota Yogyakarta dengan ini memberikan tugas kepada:',
                'content' => "<p>Nama : Staff Pelaksana Kearsipan dan Pengadministrasi Umum<br>Jabatan : Pengadministrasi Perkantoran Sub Bagian Umum</p><p>Untuk melaksanakan tugas koordinasi dan penataan kearsipan digital naskah dinas bersama Dinas Perpustakaan dan Kearsipan Kota Yogyakarta pada tanggal 20 s.d. 21 November 2026.</p>",
                'closing' => 'Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan penuh rasa tanggung jawab.',
                'tembusan' => "1. Kepala Bagian Umum dan Keuangan\n2. Pertinggal",
                'kop_type' => 'default',
                'status' => 'disetujui',
                'current_step' => count($hierarchy2),
                'total_steps' => count($hierarchy2),
                'user_id' => $admin->id,
                'approved_at' => now()->subDay()
            ]
        );

        $letter2->approvals()->delete();
        foreach ($hierarchy2 as $step) {
            LetterApproval::create([
                'letter_id' => $letter2->id,
                'step_order' => $step['step_order'],
                'role_type' => $step['role_type'],
                'approver_title' => $step['approver_title'],
                'approver_name' => $step['approver_name'],
                'approver_nip' => $step['approver_nip'],
                'user_id' => $admin->id,
                'status' => 'approved',
                'action_date' => now()->subDays(1),
                'notes' => 'Telah diperiksa dan disetujui (ACC).',
                'digital_signature' => 'PARAF-DPRD-' . substr(hash('crc32b', 'seeder2_' . $step['step_order']), 0, 8)
            ]);
        }
    }
}
