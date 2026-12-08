<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booths', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpm_id')
                ->constrained('kpms')
                ->cascadeOnDelete();

            $table->string('nama_booth');
            $table->string('lokasi')->nullable();

            // Token QR acak dan unik, bukan ID booth.
            $table->string('qr_token', 64)->unique();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booths');
    }
};