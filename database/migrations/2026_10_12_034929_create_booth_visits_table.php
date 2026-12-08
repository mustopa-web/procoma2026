<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booth_visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contingent_id')
                ->constrained('contingents')
                ->cascadeOnDelete();

            $table->foreignId('booth_id')
                ->constrained('booths')
                ->cascadeOnDelete();

            $table->timestamp('visited_at')->useCurrent();

            // Mencegah kontingen yang sama tercatat
            // dua kali pada booth yang sama.
            $table->unique(
                ['contingent_id', 'booth_id'],
                'booth_visits_contingent_booth_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booth_visits');
    }
};