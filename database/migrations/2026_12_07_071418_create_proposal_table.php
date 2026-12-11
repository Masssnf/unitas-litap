
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposal', function (Blueprint $table) {
            $table->id();

            // Identitas proposal
            $table->string('kode_proposal')->unique();
            $table->string('judul');

            // Informasi proposal
            $table->text('ringkasan');
            $table->string('bidang_penelitian')->nullable();
            $table->text('kata_kunci')->nullable();
            $table->decimal('dana_diusulkan', 15, 2)->default(0);

            // Ketua proposal dari Master Data Dosen
            $table->foreignId('ketua_dosen_id')
                ->constrained('dosen')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Periode dan skema pendaftaran
            $table->foreignId('periode_skema_id')
                ->constrained('periode_skema')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Status proposal
            $table->enum('status', [
                'Draft',
                'Diajukan',
                'Diverifikasi',
                'Direview',
                'Revisi',
                'Lolos',
                'Ditolak',
            ])->default('Draft');

            $table->dateTime('tanggal_pengajuan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposal');
    }
};