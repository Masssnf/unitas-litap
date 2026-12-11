<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skema', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jenis_skema_id')
                ->constrained('jenis_skema')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('kode_skema', 30)->unique();
            $table->string('nama_skema', 150);
            $table->text('deskripsi')->nullable();
            $table->boolean('status_skema')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skema');
    }
};
