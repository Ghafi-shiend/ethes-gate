<?php

namespace Tests\Feature;

// Menguji data dinamis dan pembatasan role pada dashboard Admin serta Finance.

use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\CashReceipt;
use App\Models\CashTransfer;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Models\User;
use App\Services\MonthlyPaymentSummary;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan dashboard Admin merangkum saldo dan aktivitas dari database.
     */
    public function test_admin_dashboard_displays_database_balances_and_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cash = CashAccount::create([
            'name' => 'Kas Operasional',
            'account_type' => 'kas',
            'opening_balance' => '1000.00',
        ]);
        $bank = CashAccount::create([
            'name' => 'Bank Utama',
            'account_type' => 'bank',
            'opening_balance' => '2500.00',
        ]);

        $this->createLedgerEntry($cash, $admin, 'credit', '200.00', 'Setoran kas');
        $this->createLedgerEntry($cash, $admin, 'debit', '50.00', 'Pengeluaran kas');

        $request = ExpenseRequest::create([
            'requester_id' => User::factory()->create(['role' => 'pemohon'])->id,
            'expense_category_id' => ExpenseCategory::create(['name' => 'Operasional'])->id,
            'title' => 'Pembelian perlengkapan',
            'description' => 'Pengajuan perlengkapan kantor.',
            'amount' => '125.00',
            'status' => ExpenseRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);
        ExpenseRequestHistory::create([
            'expense_request_id' => $request->id,
            'actor_id' => $admin->id,
            'action' => 'approved',
            'notes' => 'Aktivitas uji dashboard.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('ETHES GATE')
            ->assertSee('CASH MANAGEMENT SYSTEM')
            ->assertSee('Rp3.650,00')
            ->assertSee('Rp1.150,00')
            ->assertSee('Rp2.500,00')
            ->assertSee('Kas Operasional')
            ->assertSee('Pembelian perlengkapan')
            ->assertSee('Setoran kas')
            ->assertSee(route('admin.ledger.index'))
            ->assertSee(route('admin.audit-trail.index'));
    }

    /**
     * Memastikan dashboard Finance menampilkan ringkasan transaksi aktual.
     */
    public function test_finance_dashboard_displays_account_and_monthly_transaction_data(): void
    {
        $finance = User::factory()->create(['role' => 'finance']);
        $cash = CashAccount::create([
            'name' => 'Kas Finance',
            'account_type' => 'kas',
            'opening_balance' => '1000.00',
        ]);
        $bank = CashAccount::create([
            'name' => 'Bank Finance',
            'account_type' => 'bank',
            'opening_balance' => '2000.00',
        ]);
        $category = ExpenseCategory::create(['name' => 'Operasional']);
        $requester = User::factory()->create(['role' => 'pemohon']);

        $readyRequest = ExpenseRequest::create([
            'requester_id' => $requester->id,
            'expense_category_id' => $category->id,
            'title' => 'Tagihan siap dibayar',
            'description' => 'Pengajuan yang sudah disetujui.',
            'amount' => '120.00',
            'status' => ExpenseRequest::STATUS_APPROVED,
            'submitted_at' => now(),
        ]);
        $paidRequest = ExpenseRequest::create([
            'requester_id' => $requester->id,
            'expense_category_id' => $category->id,
            'title' => 'Tagihan sudah dibayar',
            'description' => 'Pengajuan yang sudah dibayar.',
            'amount' => '75.00',
            'status' => ExpenseRequest::STATUS_PAID,
            'submitted_at' => now(),
        ]);

        $payment = ExpensePayment::create([
            'expense_request_id' => $paidRequest->id,
            'cash_account_id' => $cash->id,
            'paid_by' => $finance->id,
            'amount' => '75.00',
            'reference' => 'PAY-DASH',
            'paid_at' => now(),
        ]);
        $this->createLedgerEntry($cash, $finance, 'debit', '75.00', 'Pembayaran pengajuan', [
            'expense_request_id' => $paidRequest->id,
            'expense_payment_id' => $payment->id,
        ]);

        $receipt = CashReceipt::create([
            'cash_account_id' => $cash->id,
            'received_by' => $finance->id,
            'amount' => '40.00',
            'description' => 'Penerimaan penjualan',
            'reference' => 'RCV-DASH',
            'received_at' => now(),
        ]);
        $this->createLedgerEntry($cash, $finance, 'credit', '40.00', 'Penerimaan penjualan', [
            'cash_receipt_id' => $receipt->id,
        ]);

        $transfer = CashTransfer::create([
            'source_account_id' => $cash->id,
            'destination_account_id' => $bank->id,
            'transferred_by' => $finance->id,
            'amount' => '25.00',
            'reference' => 'TRF-DASH',
            'description' => 'Transfer uji dashboard',
            'transferred_at' => now(),
        ]);
        $this->createLedgerEntry($cash, $finance, 'debit', '25.00', 'Transfer uji dashboard', [
            'cash_transfer_id' => $transfer->id,
            'reference' => 'TRF-DASH',
        ]);
        $this->createLedgerEntry($bank, $finance, 'credit', '25.00', 'Transfer uji dashboard', [
            'cash_transfer_id' => $transfer->id,
            'reference' => 'TRF-DASH',
        ]);

        $this->actingAs($finance)
            ->get(route('finance.dashboard'))
            ->assertOk()
            ->assertSee('ETHES GATE')
            ->assertSee('CASH MANAGEMENT SYSTEM')
            ->assertSee('Rp2.965,00')
            ->assertSee('Kas Finance')
            ->assertSee('Bank Finance')
            ->assertSee('Tagihan siap dibayar')
            ->assertSee('Rp120,00')
            ->assertSee('Rp75,00')
            ->assertSee('Rp40,00')
            ->assertSee('TRF-DASH')
            ->assertSee(route('finance.payments.index'))
            ->assertSee(route('finance.receipts.index'))
            ->assertSee(route('finance.transfers.index'))
            ->assertSee(route('finance.ledger.index'));
    }

    /**
     * Memastikan kedua dashboard memakai periode pembayaran dan pembatalan yang sama.
     */
    public function test_admin_and_finance_dashboard_report_monthly_payment_cancellations_consistently(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $finance = User::factory()->create(['role' => 'finance']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $category = ExpenseCategory::create(['name' => 'Operasional']);
        $account = CashAccount::create([
            'name' => 'Kas Dashboard',
            'account_type' => 'kas',
            'opening_balance' => '20000.00',
        ]);
        $bulanIni = now()->startOfMonth();
        $bulanLalu = $bulanIni->copy()->subMonthNoOverflow()->startOfMonth();

        $this->createPaymentRecord(
            $finance,
            $requester,
            $category,
            $account,
            'Pembayaran aktif bulan ini',
            '1000.00',
            $bulanIni->copy()->addDays(1)
        );
        $this->createPaymentRecord(
            $finance,
            $requester,
            $category,
            $account,
            'Dibatalkan bulan ini',
            '2000.00',
            $bulanIni->copy()->addDays(1),
            $bulanIni->copy()->addDays(2)
        );
        $this->createPaymentRecord(
            $finance,
            $requester,
            $category,
            $account,
            'Dibayar bulan lalu dibatalkan sekarang',
            '3000.00',
            $bulanLalu->copy()->addDays(1),
            $bulanIni->copy()->addDays(3)
        );
        $this->createPaymentRecord(
            $finance,
            $requester,
            $category,
            $account,
            'Pembatalan bulan lalu',
            '9000.00',
            $bulanLalu->copy()->addDays(1),
            $bulanLalu->copy()->addDays(2)
        );

        $summary = app(MonthlyPaymentSummary::class)->currentMonth();
        $this->assertSame(1, $summary['jumlah_pembayaran_aktif']);
        $this->assertEquals(1000, $summary['nominal_pembayaran_aktif']);
        $this->assertSame(2, $summary['jumlah_pembatalan']);
        $this->assertEquals(5000, $summary['nominal_pembatalan']);
        $this->assertEquals(1000, $summary['pengeluaran_bersih']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pembayaran Aktif Bulan Ini')
            ->assertSee('1 pembayaran aktif')
            ->assertSee('2 pembatalan')
            ->assertSee('Nominal Rp5.000,00')
            ->assertSee('Pengeluaran Bersih Bulan Ini')
            ->assertSee('Rp1.000,00');

        $this->actingAs($finance)
            ->get(route('finance.dashboard'))
            ->assertOk()
            ->assertSee('Pembayaran Aktif')
            ->assertSee('1 pembayaran aktif')
            ->assertSee('2 pembatalan')
            ->assertSee('Nominal Rp5.000,00')
            ->assertSee('Pengeluaran Bersih')
            ->assertSee('Rp1.000,00');
    }

    /**
     * Memastikan akses dashboard tetap dibatasi sesuai role yang sudah ada.
     */
    public function test_dashboard_routes_remain_restricted_to_their_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $finance = User::factory()->create(['role' => 'finance']);

        $this->actingAs($admin)->get(route('finance.dashboard'))->assertForbidden();
        $this->actingAs($finance)->get(route('admin.dashboard'))->assertForbidden();
    }

    /**
     * Membuat entri ledger untuk membantu pengujian saldo dashboard.
     */
    private function createLedgerEntry(
        CashAccount $account,
        User $actor,
        string $entryType,
        string $amount,
        string $description,
        array $additionalValues = []
    ): CashLedgerEntry {
        return CashLedgerEntry::create(array_merge([
            'cash_account_id' => $account->id,
            'actor_id' => $actor->id,
            'entry_type' => $entryType,
            'amount' => $amount,
            'description' => $description,
            'posted_at' => now(),
        ], $additionalValues));
    }

    /**
     * Membuat pembayaran fixture beserta mutasi ledger asli dan pembalik bila dibatalkan.
     */
    private function createPaymentRecord(
        User $finance,
        User $requester,
        ExpenseCategory $category,
        CashAccount $account,
        string $title,
        string $amount,
        CarbonInterface $paidAt,
        ?CarbonInterface $cancelledAt = null
    ): ExpensePayment {
        $expenseRequest = ExpenseRequest::create([
            'requester_id' => $requester->id,
            'expense_category_id' => $category->id,
            'title' => $title,
            'description' => 'Data uji ringkasan pembayaran dashboard.',
            'amount' => $amount,
            'status' => $cancelledAt ? ExpenseRequest::STATUS_APPROVED : ExpenseRequest::STATUS_PAID,
            'submitted_at' => $paidAt,
        ]);
        $payment = ExpensePayment::create([
            'expense_request_id' => $expenseRequest->id,
            'active_expense_request_id' => $cancelledAt ? null : $expenseRequest->id,
            'cash_account_id' => $account->id,
            'paid_by' => $finance->id,
            'amount' => $amount,
            'reference' => strtoupper(str_replace(' ', '-', $title)),
            'paid_at' => $paidAt,
            'cancelled_at' => $cancelledAt,
            'cancelled_by' => $cancelledAt ? $finance->id : null,
            'cancellation_reason' => $cancelledAt ? 'Pembatalan untuk pengujian dashboard.' : null,
        ]);
        $originalEntry = $this->createLedgerEntry($account, $finance, 'debit', $amount, 'Pembayaran '.$title, [
            'expense_request_id' => $expenseRequest->id,
            'expense_payment_id' => $payment->id,
            'reference' => $payment->reference,
            'posted_at' => $paidAt,
        ]);

        if ($cancelledAt) {
            $this->createLedgerEntry($account, $finance, 'credit', $amount, 'Pembalikan '.$title, [
                'expense_request_id' => $expenseRequest->id,
                'reversal_of_ledger_entry_id' => $originalEntry->id,
                'reference' => 'REV-'.$payment->id,
                'posted_at' => $cancelledAt,
            ]);
        }

        return $payment;
    }
}
