<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Pengguna yang melakukan aktivitas.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis aktivitas yang dilakukan.
            $table->string('activity');

            // Keterangan aktivitas.
            $table->text('description')->nullable();

            // Alamat IP pengguna.
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            // Mempercepat pencarian berdasarkan aktivitas dan waktu.
            $table->index(['activity', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};