<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dispositions', function (Blueprint $table) {
            $table->foreignId('recipient_user_id')
                ->nullable()
                ->after('user_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->string('attendance_photo_path')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        DB::table('dispositions')
            ->where('status', 'hadir')
            ->update(['status' => 'approved']);

        Schema::table('dispositions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recipient_user_id');
            $table->dropColumn(['attendance_photo_path', 'attended_at']);
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->change();
        });
    }
};
