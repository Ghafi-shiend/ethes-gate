<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\CashReceipt;
use App\Models\CashTransfer;
use App\Models\Division;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Tests\TestCase;

class ResetTestTransactionsCommandTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan pratinjau menampilkan jumlah tanpa mengubah data.
     */
    public function test_preview_does_not_delete_any_data(): void
    {
        $records = $this->createTransactionRecords();

        $this->artisan('finora:reset-test-transactions')
            ->expectsTable(
                ['Tabel', 'Jumlah record'],
                [
                    ['cash_ledger_entries', 5],
                    ['expense_payments', 1],
                    ['cash_receipts', 1],
                    ['cash_transfers', 1],
                    ['expense_request_histories', 1],
                    ['expense_requests', 1],
                ]
            )
            ->assertExitCode(0);
        $this->assertDatabaseHas('expense_requests', ['id' => $records['request']->id]);
        $this->assertDatabaseHas('cash_ledger_entries', ['id' => $records['ledger']->id]);
        $this->assertDatabaseHas('cash_accounts', [
            'id' => $records['source']->id,
            'opening_balance' => '500.00',
        ]);
    }

    /**
     * Memastikan reset hanya menghapus transaksi dan saldo akhir menjadi nol.
     */
    public function test_confirmed_reset_preserves_master_data_and_login_accounts(): void
    {
        $records = $this->createTransactionRecords();

        $exitCode = Artisan::call('finora:reset-test-transactions', [
            '--confirm' => 'HAPUS-TRANSAKSI-ETHES-GATE',
        ]);

        $this->assertSame(0, $exitCode);

        foreach ([
            'cash_ledger_entries',
            'expense_payments',
            'cash_receipts',
            'cash_transfers',
            'expense_request_histories',
            'expense_requests',
        ] as $table) {
            $this->assertDatabaseCount($table, 0);
        }

        $this->assertDatabaseHas('users', [
            'id' => $records['user']->id,
            'email' => $records['user']->email,
            'password' => $records['user']->password,
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('divisions', [
            'id' => $records['division']->id,
            'name' => 'Operasional Uji',
        ]);
        $this->assertDatabaseHas('expense_categories', [
            'id' => $records['category']->id,
            'name' => 'Pengujian',
        ]);
        $this->assertDatabaseHas('audit_logs', ['id' => $records['audit']->id]);

        foreach ([
            [$records['source'], 'Kas Sumber Uji', 'kas'],
            [$records['destination'], 'Bank Tujuan Uji', 'bank'],
        ] as [$account, $name, $type]) {
            $this->assertDatabaseHas('cash_accounts', [
                'id' => $account->id,
                'name' => $name,
                'account_type' => $type,
                'opening_balance' => '0.00',
                'is_active' => true,
            ]);
        }

        $this->assertSame('0.00', $records['source']->fresh()->currentBalance());
        $this->assertSame('0.00', $records['destination']->fresh()->currentBalance());
    }

    /**
     * Memastikan kegagalan saat pembaruan saldo membatalkan seluruh penghapusan.
     */
    public function test_database_failure_rolls_back_the_entire_reset(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Pengujian kegagalan ini memakai trigger khusus SQLite.');
        }

        $records = $this->createTransactionRecords();
        DB::unprepared(
            "CREATE TRIGGER fail_cash_account_reset
            BEFORE UPDATE OF opening_balance ON cash_accounts
            BEGIN
                SELECT RAISE(ABORT, 'Simulasi kegagalan reset');
            END;"
        );

        $exitCode = null;
        $queryFailed = false;

        try {
            $exitCode = Artisan::call('finora:reset-test-transactions', [
                '--confirm' => 'HAPUS-TRANSAKSI-ETHES-GATE',
            ]);
        } catch (QueryException $exception) {
            $queryFailed = true;
        }

        DB::unprepared('DROP TRIGGER fail_cash_account_reset');

        $this->assertTrue($queryFailed || $exitCode !== 0);
        $this->assertDatabaseHas('expense_requests', ['id' => $records['request']->id]);
        $this->assertDatabaseHas('expense_payments', [
            'expense_request_id' => $records['request']->id,
        ]);
        $this->assertGreaterThan(0, DB::table('cash_ledger_entries')->count());
        $this->assertDatabaseHas('cash_accounts', [
            'id' => $records['source']->id,
            'opening_balance' => '500.00',
        ]);
    }

    /**
     * Membuat seluruh jenis data transaksi beserta relasi foreign key-nya.
     *
     * @return array<string, mixed>
     */
    private function createTransactionRecords(): array
    {
        $user = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Operasional Uji']);
        $category = ExpenseCategory::create(['name' => 'Pengujian']);
        $source = CashAccount::create([
            'name' => 'Kas Sumber Uji',
            'account_type' => 'kas',
            'opening_balance' => '500.00',
            'is_active' => true,
        ]);
        $destination = CashAccount::create([
            'name' => 'Bank Tujuan Uji',
            'account_type' => 'bank',
            'opening_balance' => '250.00',
            'is_active' => true,
        ]);
        $request = ExpenseRequest::create([
            'requester_id' => $user->id,
            'division_id' => $division->id,
            'expense_category_id' => $category->id,
            'title' => 'Transaksi pengujian',
            'description' => 'Data untuk pengujian reset transaksi.',
            'amount' => '100.00',
            'status' => ExpenseRequest::STATUS_PAID,
            'submitted_at' => now(),
        ]);
        ExpenseRequestHistory::create([
            'expense_request_id' => $request->id,
            'actor_id' => $user->id,
            'action' => 'approved',
            'notes' => 'Persetujuan pengujian.',
        ]);
        $payment = ExpensePayment::create([
            'expense_request_id' => $request->id,
            'active_expense_request_id' => null,
            'cash_account_id' => $source->id,
            'paid_by' => $user->id,
            'amount' => '100.00',
            'reference' => 'PAY-RESET-TEST',
            'paid_at' => now(),
            'cancelled_at' => now(),
            'cancelled_by' => $user->id,
            'cancellation_reason' => 'Pembatalan untuk pengujian reset.',
        ]);
        $receipt = CashReceipt::create([
            'cash_account_id' => $destination->id,
            'received_by' => $user->id,
            'amount' => '75.00',
            'description' => 'Penerimaan pengujian.',
            'reference' => 'REC-RESET-TEST',
            'received_at' => now(),
        ]);
        $transfer = CashTransfer::create([
            'source_account_id' => $source->id,
            'destination_account_id' => $destination->id,
            'transferred_by' => $user->id,
            'amount' => '25.00',
            'reference' => 'TRF-RESET-TEST',
            'description' => 'Transfer pengujian.',
            'transferred_at' => now(),
        ]);
        $ledger = CashLedgerEntry::create([
            'cash_account_id' => $source->id,
            'actor_id' => $user->id,
            'expense_request_id' => $request->id,
            'expense_payment_id' => $payment->id,
            'entry_type' => 'debit',
            'amount' => '100.00',
            'description' => 'Pembayaran pengujian.',
            'reference' => 'PAY-RESET-TEST',
            'posted_at' => now(),
        ]);
        CashLedgerEntry::create([
            'cash_account_id' => $source->id,
            'actor_id' => $user->id,
            'expense_request_id' => $request->id,
            'reversal_of_ledger_entry_id' => $ledger->id,
            'entry_type' => 'credit',
            'amount' => '100.00',
            'description' => 'Pembalik pengujian.',
            'reference' => 'REV-RESET-TEST',
            'posted_at' => now(),
        ]);
        CashLedgerEntry::create([
            'cash_account_id' => $destination->id,
            'actor_id' => $user->id,
            'cash_receipt_id' => $receipt->id,
            'entry_type' => 'credit',
            'amount' => '75.00',
            'description' => 'Penerimaan pengujian.',
            'reference' => 'REC-RESET-TEST',
            'posted_at' => now(),
        ]);
        CashLedgerEntry::create([
            'cash_account_id' => $source->id,
            'actor_id' => $user->id,
            'cash_transfer_id' => $transfer->id,
            'entry_type' => 'debit',
            'amount' => '25.00',
            'description' => 'Transfer keluar pengujian.',
            'reference' => 'TRF-RESET-TEST',
            'posted_at' => now(),
        ]);
        CashLedgerEntry::create([
            'cash_account_id' => $destination->id,
            'actor_id' => $user->id,
            'cash_transfer_id' => $transfer->id,
            'entry_type' => 'credit',
            'amount' => '25.00',
            'description' => 'Transfer masuk pengujian.',
            'reference' => 'TRF-RESET-TEST',
            'posted_at' => now(),
        ]);
        $audit = AuditLog::create([
            'user_id' => $user->id,
            'activity' => 'login',
            'description' => 'Riwayat audit yang tidak dihapus.',
            'ip_address' => '127.0.0.1',
        ]);

        return compact(
            'user',
            'division',
            'category',
            'source',
            'destination',
            'request',
            'ledger',
            'audit'
        );
    }
}
