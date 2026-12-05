<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel master divisi perusahaan.
     */
    public function up(): void
    {
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();

            // Nama divisi harus unik agar tidak ada duplikasi.
            $table->string('name')->unique();

            // Keterangan tambahan mengenai divisi.
            $table->text('description')->nullable();

            // Mencatat waktu pembuatan dan perubahan data.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel divisi jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};