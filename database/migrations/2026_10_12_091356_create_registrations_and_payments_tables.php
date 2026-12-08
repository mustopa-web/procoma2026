<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Registrasi Kontingen PROCOMA 2026
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique(); // Nomor registrasi unik
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('contingent_id')->constrained()->onDelete('cascade');
            
            // Snapshot data keuangan & jumlah delegasi (aturan bisnis)
            $table->integer('delegation_count'); // 10 - 20 orang
            $table->decimal('unit_price', 10, 2)->default(100000.00); // Rp 100.000 per orang
            $table->decimal('total_amount', 12, 2); // delegation_count * unit_price
            
            // Status alur pendaftaran
            $table->string('registration_status')->default('submitted'); // submitted, needs_revision, approved, rejected
            $table->timestamp('submitted_at')->nullable();
            
            // Catatan verifikasi admin
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->timestamps();
        });

        // Tabel Pembayaran PROCOMA 2026
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            
            $table->string('payment_method'); // DANA atau BRI
            $table->decimal('amount', 12, 2);
            $table->string('payment_status')->default('unpaid'); // unpaid, pending_verification, rejected, paid
            
            // Referensi file bukti transfer di storage privat
            $table->string('proof_file_path')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            
            // Verifikasi Admin
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('registrations');
    }
};