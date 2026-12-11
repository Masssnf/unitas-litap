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
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->string('nidn', 30)->unique();
            $table->string('nama_dosen');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('email')->unique();
            $table->string('telepon_dosen', 20)->nullable();
            $table->text('alamat_dosen')->nullable();
            $table->boolean('status_dosen')->default(true);

            $table->foreignId('fakultas_id')
                ->constrained('fakultas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('prodi_id')
                ->constrained('prodi')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
