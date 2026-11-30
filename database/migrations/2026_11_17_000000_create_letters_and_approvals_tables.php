<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('letter_number')->unique();
            $table->string('classification_code')->nullable(); // e.g. 005, 170, 800, 900
            $table->string('letter_type')->default('undangan'); // undangan, tugas, nota_dinas, keputusan, biasa
            $table->string('title'); // Perihal / Hal
            $table->date('letter_date');
            $table->string('urgency')->default('Biasa'); // Biasa, Penting, Segera, Sangat Segera, Rahasia
            $table->string('attachment')->default('-'); // misal: -, 1 Berkas, 2 Lembar
            $table->text('recipient'); // Kepada Yth.
            $table->text('recipient_address')->nullable(); // Di Tempat, Yogyakarta
            $table->string('division'); // Bagian / Subbag pengirim di DPRD Kota Yogyakarta
            
            // Penandatangan Akhir
            $table->string('signatory_title')->default('Sekretaris DPRD Kota Yogyakarta');
            $table->string('signatory_name')->default('H. Basuki Hari Saksono, S.H.');
            $table->string('signatory_nip')->nullable();

            // Isi Naskah Dinas
            $table->text('opening')->nullable(); // Kalimat pembuka
            $table->longText('content'); // Isi / rincian acara
            $table->text('closing')->nullable(); // Kalimat penutup
            $table->text('tembusan')->nullable(); // Tembusan surat

            // Pengaturan Kop Surat
            $table->string('kop_type')->default('default'); // default, dprd_dewan, custom
            $table->string('kop_image_path')->nullable(); // Jika upload kop kustom

            // Status & Approval Tracking
            $table->string('status')->default('menunggu_acc'); // draft, menunggu_acc, disetujui, ditolak, diarsipkan
            $table->integer('current_step')->default(1);
            $table->integer('total_steps')->default(4);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Pembuat/Konseptor
            $table->foreignId('archive_id')->nullable()->constrained('archives')->nullOnDelete(); // Terhubung ke arsip
            $table->text('rejection_notes')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });

        Schema::create('letter_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete();
            $table->integer('step_order'); // 1, 2, 3, 4
            $table->string('role_type'); // konseptor, verifikator_1, verifikator_2, penandatangan
            $table->string('approver_title'); // Jabatan, e.g. Kepala Sub Bagian Umum, Kepala Bagian Umum & Keuangan
            $table->string('approver_name'); // Nama pejabat
            $table->string('approver_nip')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamp('action_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('digital_signature')->nullable(); // Kode hash verifikasi paraf / barcode
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_approvals');
        Schema::dropIfExists('letters');
    }
};
