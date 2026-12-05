<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengajuan, approval, pembayaran, penerimaan, transfer, dan ledger.
     */
    public function up(): void
    {
        Schema::create('expense_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('expense_category_id')->constrained('expense_categories')->restrictOnDelete();
            $table->string('title', 150);
            $table->text('description');
            $table->decimal('amount', 15, 2);
            $table->string('status', 30)->default('pending')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_request_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_request_id')->constrained('expense_requests')->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 30);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_request_id')->unique()->constrained('expense_requests')->restrictOnDelete();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('reference', 100)->nullable();
            $table->timestamp('paid_at');
            $table->timestamps();
        });

        Schema::create('cash_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('reference', 100)->nullable();
            $table->timestamp('received_at');
            $table->timestamps();
        });

        Schema::create('cash_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('destination_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('transferred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('reference', 100)->nullable();
            $table->text('description')->nullable();
            $table->timestamp('transferred_at');
            $table->timestamps();
        });

        Schema::create('cash_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('expense_request_id')->nullable()->constrained('expense_requests')->restrictOnDelete();
            $table->foreignId('expense_payment_id')->nullable()->unique()->constrained('expense_payments')->restrictOnDelete();
            $table->foreignId('cash_receipt_id')->nullable()->unique()->constrained('cash_receipts')->restrictOnDelete();
            $table->foreignId('cash_transfer_id')->nullable()->constrained('cash_transfers')->restrictOnDelete();
            $table->string('entry_type', 10);
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('reference', 100)->nullable();
            $table->timestamp('posted_at');
            $table->timestamps();
            $table->index(['cash_account_id', 'posted_at']);
        });
    }

    /**
     * Menghapus tabel dalam urutan yang menjaga relasi foreign key.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_ledger_entries');
        Schema::dropIfExists('cash_transfers');
        Schema::dropIfExists('cash_receipts');
        Schema::dropIfExists('expense_payments');
        Schema::dropIfExists('expense_request_histories');
        Schema::dropIfExists('expense_requests');
    }
};
