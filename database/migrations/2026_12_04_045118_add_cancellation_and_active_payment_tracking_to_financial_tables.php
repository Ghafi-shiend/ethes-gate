<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan status pembatalan, pembayaran aktif, dan relasi mutasi pembalik.
     */
    public function up(): void
    {
        // Kolom dibuat terpisah agar migration dapat dilanjutkan setelah DDL MySQL parsial.
        if (!Schema::hasColumn('expense_payments', 'cancelled_at')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->timestamp('cancelled_at')->nullable();
            });
        }

        if (!Schema::hasColumn('expense_payments', 'cancelled_by')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->foreignId('cancelled_by')->nullable();
            });
        }

        if (!Schema::hasColumn('expense_payments', 'cancellation_reason')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->text('cancellation_reason')->nullable();
            });
        }

        if (!Schema::hasColumn('expense_payments', 'active_expense_request_id')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->unsignedBigInteger('active_expense_request_id')->nullable();
            });
        }

        // Menandai pembayaran lama sebagai aktif tanpa mengubah datanya.
        DB::table('expense_payments')
            ->whereNull('active_expense_request_id')
            ->update(['active_expense_request_id' => DB::raw('expense_request_id')]);

        // Ganti unique request lama dengan index biasa agar foreign key tetap didukung.
        if (
            DB::getDriverName() === 'mysql'
            && $this->foreignKeyExists('expense_payments', 'expense_payments_expense_request_id_foreign', 'expense_request_id', 'expense_requests')
        ) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->dropForeign(['expense_request_id']);
            });
        }

        if (!$this->indexExists('expense_payments', 'expense_payments_request_id_index')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->index('expense_request_id', 'expense_payments_request_id_index');
            });
        }

        if ($this->indexExists('expense_payments', 'expense_payments_expense_request_id_unique')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->dropUnique('expense_payments_expense_request_id_unique');
            });
        }

        if (!$this->foreignKeyExists('expense_payments', 'expense_payments_expense_request_id_foreign', 'expense_request_id', 'expense_requests')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->foreign('expense_request_id')
                    ->references('id')
                    ->on('expense_requests')
                    ->restrictOnDelete();
            });
        }

        if (!$this->foreignKeyExists('expense_payments', 'expense_payments_cancelled_by_foreign', 'cancelled_by', 'users')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->foreign('cancelled_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            });
        }

        if (!$this->foreignKeyExists('expense_payments', 'expense_payments_active_expense_request_id_foreign', 'active_expense_request_id', 'expense_requests')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->foreign('active_expense_request_id')
                    ->references('id')
                    ->on('expense_requests')
                    ->restrictOnDelete();
            });
        }

        if (!$this->indexExists('expense_payments', 'expense_payments_active_expense_request_id_unique')) {
            Schema::table('expense_payments', function (Blueprint $table) {
                $table->unique('active_expense_request_id');
            });
        }

        if (!Schema::hasColumn('cash_ledger_entries', 'reversal_of_ledger_entry_id')) {
            Schema::table('cash_ledger_entries', function (Blueprint $table) {
                $table->unsignedBigInteger('reversal_of_ledger_entry_id')->nullable();
            });
        }

        if (!$this->foreignKeyExists('cash_ledger_entries', 'cash_ledger_entries_reversal_of_ledger_entry_id_foreign', 'reversal_of_ledger_entry_id', 'cash_ledger_entries')) {
            Schema::table('cash_ledger_entries', function (Blueprint $table) {
                $table->foreign('reversal_of_ledger_entry_id')
                    ->references('id')
                    ->on('cash_ledger_entries')
                    ->restrictOnDelete();
            });
        }

        if (!$this->indexExists('cash_ledger_entries', 'cash_ledger_entries_reversal_of_ledger_entry_id_unique')) {
            Schema::table('cash_ledger_entries', function (Blueprint $table) {
                $table->unique('reversal_of_ledger_entry_id');
            });
        }
    }

    /**
     * Mengembalikan skema hanya jika belum ada riwayat yang tidak kompatibel.
     */
    public function down(): void
    {
        $hasCancellations = DB::table('expense_payments')
            ->whereNotNull('cancelled_at')
            ->exists();
        $hasReversals = DB::table('cash_ledger_entries')
            ->whereNotNull('reversal_of_ledger_entry_id')
            ->exists();
        $hasMultiplePayments = DB::table('expense_payments')
            ->select('expense_request_id')
            ->groupBy('expense_request_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasCancellations || $hasReversals || $hasMultiplePayments) {
            throw new \RuntimeException(
                'Migration tidak dapat dibatalkan karena sudah ada riwayat pembatalan atau pembayaran ulang.'
            );
        }

        Schema::table('cash_ledger_entries', function (Blueprint $table) {
            $table->dropUnique('cash_ledger_entries_reversal_of_ledger_entry_id_unique');
            $table->dropForeign(['reversal_of_ledger_entry_id']);
            $table->dropColumn('reversal_of_ledger_entry_id');
        });

        Schema::table('expense_payments', function (Blueprint $table) {
            $table->dropUnique('expense_payments_active_expense_request_id_unique');
            $table->dropForeign(['active_expense_request_id']);
            $table->dropForeign(['cancelled_by']);
            $table->dropColumn([
                'cancelled_at',
                'cancelled_by',
                'cancellation_reason',
                'active_expense_request_id',
            ]);
            $table->unique('expense_request_id');
            $table->dropIndex('expense_payments_request_id_index');
        });
    }

    /**
     * Memeriksa index pada MySQL atau SQLite tanpa memasang dependency tambahan.
     */
    private function indexExists(string $table, string $index): bool
    {
        if (DB::getDriverName() === 'mysql') {
            return DB::selectOne(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? LIMIT 1',
                [$table, $index]
            ) !== null;
        }

        if (DB::getDriverName() === 'sqlite') {
            foreach (DB::select("PRAGMA index_list('{$table}')") as $row) {
                if ($row->name === $index) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Memeriksa foreign key berdasarkan kolom dan tabel tujuan.
     */
    private function foreignKeyExists(string $table, string $name, string $column, string $referencedTable): bool
    {
        if (DB::getDriverName() === 'mysql') {
            return DB::selectOne(
                'SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema = DATABASE() AND table_name = ? AND constraint_name = ? AND constraint_type = ? LIMIT 1',
                [$table, $name, 'FOREIGN KEY']
            ) !== null;
        }

        if (DB::getDriverName() === 'sqlite') {
            foreach (DB::select("PRAGMA foreign_key_list('{$table}')") as $row) {
                if ($row->from === $column && $row->table === $referencedTable) {
                    return true;
                }
            }
        }

        return false;
    }
};
