<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update dispositions table
        Schema::table('dispositions', function (Blueprint $table) {
            // Drop old foreign keys and columns
            $table->dropConstrainedForeignId('from_user');
            $table->dropConstrainedForeignId('to_user');
            // from_user dan to_user sudah dihapus oleh dropConstrainedForeignId().
            // Hapus hanya kolom note agar tidak mencoba menghapus kolom dua kali.
            $table->dropColumn('note');
        });

        Schema::table('dispositions', function (Blueprint $table) {
            // Add new columns
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->date('disposition_date');
        });

        // Update activity_logs table
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('activity');
            $table->string('action');
            $table->text('description')->nullable();
            $table->foreignId('archive_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Revert dispositions table
        Schema::table('dispositions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['description', 'disposition_date']);
        });

        Schema::table('dispositions', function (Blueprint $table) {
            $table->foreignId('from_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user')->constrained('users')->cascadeOnDelete();
            $table->text('note')->nullable();
        });

        // Revert activity_logs table
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('archive_id');
            $table->dropColumn(['action', 'description']);
            $table->string('activity');
        });
    }
};
