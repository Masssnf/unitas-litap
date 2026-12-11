<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('dosen_id')
                ->nullable()
                ->unique()
                ->after('id')
                ->constrained('dosen')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->boolean('status_pengguna')
                ->default(true)
                ->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->dropUnique(['dosen_id']);
            $table->dropColumn(['dosen_id', 'status_pengguna']);
        });
    }
};
