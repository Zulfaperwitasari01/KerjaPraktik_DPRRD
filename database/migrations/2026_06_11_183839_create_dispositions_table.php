<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispositions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('archive_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('from_user')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('to_user')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->text('note')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositions');
    }
};