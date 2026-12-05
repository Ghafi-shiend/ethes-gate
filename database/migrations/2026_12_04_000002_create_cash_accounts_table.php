<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel akun kas dan bank tanpa menghapus data lama.
     */
    public function up(): void
    {
        Schema::create('cash_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('account_type', 10);
            $table->string('account_number', 50)->nullable()->unique();
            $table->string('bank_name', 100)->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel akun saat migration ini di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_accounts');
    }
};
