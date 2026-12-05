<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi divisi pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghubungkan pengguna dengan tabel divisions.
            // Nullable berarti Admin, Approver, dan Finance
            // boleh tidak memiliki divisi.
            $table->foreignId('division_id')
                ->nullable()
                ->after('division')
                ->constrained('divisions')
                ->nullOnDelete();
        });
    }

    /**
     * Menghapus relasi divisi ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('division_id');
        });
    }
};