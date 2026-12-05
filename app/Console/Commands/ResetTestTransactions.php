<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetTestTransactions extends Command
{
    /**
     * Perintah hanya menghapus transaksi jika frasa konfirmasi ditulis lengkap.
     */
    protected $signature = 'finora:reset-test-transactions
                            {--confirm= : Ketik HAPUS-TRANSAKSI-ETHES-GATE untuk menjalankan reset}';

    /**
     * Menampilkan pratinjau dan mereset transaksi demonstrasi secara atomik.
     */
    protected $description = 'Menampilkan jumlah data transaksi dan meresetnya setelah konfirmasi eksplisit.';

    /**
     * Daftar tabel transaksi dalam urutan penghapusan yang aman.
     *
     * @var array<int, string>
     */
    private array $transactionTables = [
        'cash_ledger_entries',
        'expense_payments',
        'cash_receipts',
        'cash_transfers',
        'expense_request_histories',
        'expense_requests',
    ];

    /**
     * Menampilkan jumlah data dan menjalankan reset hanya dengan konfirmasi.
     */
    public function handle(): int
    {
        $this->displayPreview();

        if ($this->option('confirm') !== 'HAPUS-TRANSAKSI-ETHES-GATE') {
            $this->warn('Mode pratinjau: belum ada data yang dihapus.');
            $this->line(
                'Untuk menyetujui reset, jalankan ulang dengan --confirm=HAPUS-TRANSAKSI-ETHES-GATE.'
            );

            return self::SUCCESS;
        }

        DB::transaction(function (): void {
            // Mengunci akun agar transaksi baru tidak memakai saldo selama reset.
            DB::table('cash_accounts')->lockForUpdate()->get(['id']);

            // Hapus mutasi pembalik terlebih dahulu karena mereferensikan mutasi asli.
            DB::table('cash_ledger_entries')
                ->whereNotNull('reversal_of_ledger_entry_id')
                ->delete();
            DB::table('cash_ledger_entries')->delete();

            // Hapus tabel anak sebelum data pengajuan yang direferensikannya.
            DB::table('expense_payments')->delete();
            DB::table('cash_receipts')->delete();
            DB::table('cash_transfers')->delete();
            DB::table('expense_request_histories')->delete();
            DB::table('expense_requests')->delete();

            // Saldo akun dihitung dari saldo awal dan ledger; akun tetap dipertahankan.
            DB::table('cash_accounts')->update([
                'opening_balance' => '0.00',
                'updated_at' => now(),
            ]);
        }, 3);

        $this->info('Reset transaksi berhasil. Data master dan akun login tetap dipertahankan.');

        return self::SUCCESS;
    }

    /**
     * Menampilkan tabel yang akan dikosongkan dan akun yang saldonya disetel nol.
     */
    private function displayPreview(): void
    {
        $rows = [];

        foreach ($this->transactionTables as $table) {
            $rows[] = [$table, DB::table($table)->count()];
        }

        $this->info('Pratinjau data transaksi yang akan dihapus:');
        $this->table(['Tabel', 'Jumlah record'], $rows);

        $accountCount = DB::table('cash_accounts')->count();
        $this->line(
            "cash_accounts: {$accountCount} akun dipertahankan; saldo awal akan disetel menjadi Rp0."
        );
        $this->line('users, divisions, expense_categories, dan audit_logs tidak dihapus.');
    }
}
