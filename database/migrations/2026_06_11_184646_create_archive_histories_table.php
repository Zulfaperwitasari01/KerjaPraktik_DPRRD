<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archive_histories', function (Blueprint $table) {

            $table->id();

            $table->foreignId('archive_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('action');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archive_histories');
    }
};