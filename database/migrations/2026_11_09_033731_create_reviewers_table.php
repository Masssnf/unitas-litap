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
        Schema::create('reviewer', function (Blueprint $table) {
            $table->id();
            $table->string('nama_reviewer');
            $table->string('email')->unique();
            $table->string('telepon_reviewer', 20)->nullable();
            $table->string('institusi')->nullable();
            $table->string('bidang_keahlian')->nullable();
            $table->boolean('status_reviewer')->default(true);

            $table->foreignId('jenis_reviewer_id')
                ->constrained('jenis_reviewer')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('dosen_id')
                ->nullable()
                ->constrained('dosen')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviewer');
    }
};
