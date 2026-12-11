<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('periode_skema', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_id')
                ->constrained('periode')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('skema_id')
                ->constrained('skema')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('tahun_anggaran_id')
                ->constrained('tahun_anggaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->boolean('status_periode_skema')->default(true);

            $table->text('keterangan')->nullable();

    $table->unique(['periode_id', 'skema_id', 'tahun_anggaran_id'], 'periode_skema_unique');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_skema');
    }
};
