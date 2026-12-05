<?php

namespace Tests\Feature\Finance;

// Menguji pengajuan, approval, pembayaran, penerimaan, transfer, dan ledger.

use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan pengajuan dapat direvisi, disetujui, dan dibayar satu kali.
     */
    public function test_request_return_approval_and_single_payment_workflow(): void
    {
        $category = ExpenseCategory::create(['name' => 'Perjalanan']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $approver = User::factory()->create(['role' => 'approver']);
        $finance = User::factory()->create(['role' => 'finance']);
        $account = $this->createAccount('500000.00');

        $this->actingAs($requester)
            ->get(route('pemohon.requests.create'))
            ->assertOk();

        $this->post(route('pemohon.requests.store'), [
            'expense_category_id' => $category->id,
            'title' => 'Biaya perjalanan',
            'description' => 'Perjalanan dinas ke kantor cabang.',
            'amount' => '125000.00',
        ])->assertRedirect(route('pemohon.requests.index'));

        $expenseRequest = ExpenseRequest::firstOrFail();
        $this->assertSame(ExpenseRequest::STATUS_PENDING, $expenseRequest->status);
        $this->assertDatabaseHas('expense_request_histories', [
            'expense_request_id' => $expenseRequest->id,
            'action' => 'submitted',
        ]);

        $this->actingAs($approver)
            ->get(route('approver.requests.show', $expenseRequest))
            ->assertOk();

        $this->post(route('approver.requests.return', $expenseRequest), [
            'notes' => 'Lampirkan rincian perjalanan.',
        ])->assertRedirect(route('approver.requests.index'));

        $this->assertSame(ExpenseRequest::STATUS_REVISION_REQUESTED, $expenseRequest->fresh()->status);
        $this->assertDatabaseHas('expense_request_histories', [
            'expense_request_id' => $expenseRequest->id,
            'action' => 'returned',
            'notes' => 'Lampirkan rincian perjalanan.',
        ]);

        $this->actingAs($requester)
            ->get(route('pemohon.requests.edit', $expenseRequest))
            ->assertOk();

        $this->put(route('pemohon.requests.update', $expenseRequest), [
            'expense_category_id' => $category->id,
            'title' => 'Biaya perjalanan revisi',
            'description' => 'Perjalanan dinas dengan rincian lengkap.',
            'amount' => '125000.00',
        ])->assertRedirect(route('pemohon.requests.index'));

        $this->assertSame(ExpenseRequest::STATUS_PENDING, $expenseRequest->fresh()->status);

        $this->actingAs($approver)
            ->post(route('approver.requests.approve', $expenseRequest), [
                'notes' => 'Disetujui.',
            ])->assertRedirect(route('approver.requests.index'));

        $this->assertSame(ExpenseRequest::STATUS_APPROVED, $expenseRequest->fresh()->status);
        $this->assertTrue($account->fresh()->hasSufficientBalance('125000.00'));
        $this->actingAs($finance)
            ->get(route('finance.payments.index'))
            ->assertOk();

        $paymentResponse = $this->actingAs($finance)
            ->post(route('finance.payments.store', $expenseRequest), [
                'cash_account_id' => $account->id,
                'reference' => 'PAY-001',
            ]);
        $paymentResponse->assertSessionHasNoErrors()
            ->assertRedirect(route('finance.payments.index'));

        $this->assertSame(ExpenseRequest::STATUS_PAID, $expenseRequest->fresh()->status);
        $this->assertDatabaseHas('expense_payments', [
            'expense_request_id' => $expenseRequest->id,
            'amount' => '125000.00',
        ]);
        $this->assertSame(1, CashLedgerEntry::where('expense_request_id', $expenseRequest->id)->count());
        $this->assertSame('375000.00', $account->fresh()->currentBalance());
        $this->get(route('finance.ledger.index'))->assertOk();

        $this->post(route('finance.payments.store', $expenseRequest), [
            'cash_account_id' => $account->id,
        ])->assertSessionHasErrors('expense_request');

        $this->assertSame(1, ExpensePayment::where('expense_request_id', $expenseRequest->id)->count());
        $this->assertSame(1, CashLedgerEntry::where('expense_request_id', $expenseRequest->id)->count());
        $this->assertSame(5, ExpenseRequestHistory::where('expense_request_id', $expenseRequest->id)->count());

        // Master data yang sudah dipakai transaksi tidak dapat mengubah saldo awal atau menghapus riwayat.
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->put(route('admin.cash-accounts.update', $account), [
                'name' => $account->name,
                'account_type' => 'kas',
                'opening_balance' => '600000.00',
                'is_active' => '1',
            ])->assertSessionHasErrors('opening_balance');

        $this->delete(route('admin.cash-accounts.destroy', $account))
            ->assertSessionHas('error');
        $this->delete(route('admin.expense-categories.destroy', $category))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('cash_accounts', ['id' => $account->id]);
        $this->assertDatabaseHas('expense_categories', ['id' => $category->id]);
    }

    /**
     * Memastikan pengajuan yang belum disetujui tidak dapat dibayar.
     */
    public function test_unapproved_request_cannot_be_paid(): void
    {
        $category = ExpenseCategory::create(['name' => 'Perlengkapan']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $finance = User::factory()->create(['role' => 'finance']);
        $account = $this->createAccount('100000.00');

        $this->actingAs($requester)->post(route('pemohon.requests.store'), [
            'expense_category_id' => $category->id,
            'title' => 'Pembelian perlengkapan',
            'description' => 'Perlengkapan kantor.',
            'amount' => '10000.00',
        ]);

        $expenseRequest = ExpenseRequest::firstOrFail();
        $this->actingAs($finance)
            ->from(route('finance.payments.index'))
            ->post(route('finance.payments.store', $expenseRequest), [
                'cash_account_id' => $account->id,
            ])
            ->assertSessionHasErrors('expense_request');

        $this->assertSame(0, ExpensePayment::count());
        $this->assertSame(0, CashLedgerEntry::count());
        $this->assertSame('100000.00', $account->fresh()->currentBalance());
    }

    /**
     * Memastikan penolakan memerlukan alasan dan tersimpan sebagai riwayat.
     */
    public function test_approver_rejection_requires_a_reason_and_is_recorded(): void
    {
        $category = ExpenseCategory::create(['name' => 'Konsumsi']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $approver = User::factory()->create(['role' => 'approver']);

        $this->actingAs($requester)->post(route('pemohon.requests.store'), [
            'expense_category_id' => $category->id,
            'title' => 'Biaya konsumsi',
            'description' => 'Konsumsi rapat.',
            'amount' => '50000.00',
        ]);

        $expenseRequest = ExpenseRequest::firstOrFail();
        $this->actingAs($approver)
            ->post(route('approver.requests.reject', $expenseRequest), ['notes' => ''])
            ->assertSessionHasErrors('notes');

        $this->post(route('approver.requests.reject', $expenseRequest), [
            'notes' => 'Dokumen pendukung tidak lengkap.',
        ])->assertRedirect(route('approver.requests.index'));

        $this->assertSame(ExpenseRequest::STATUS_REJECTED, $expenseRequest->fresh()->status);
        $this->assertDatabaseHas('expense_request_histories', [
            'expense_request_id' => $expenseRequest->id,
            'action' => 'rejected',
            'notes' => 'Dokumen pendukung tidak lengkap.',
        ]);
    }

    /**
     * Memastikan kas masuk menambah saldo dan membuat catatan kredit ledger.
     */
    public function test_cash_receipt_increases_balance_and_creates_ledger_entry(): void
    {
        $finance = User::factory()->create(['role' => 'finance']);
        $account = $this->createAccount('100.00');

        $this->actingAs($finance)
            ->get(route('finance.receipts.index'))
            ->assertOk();

        $this->post(route('finance.receipts.store'), [
            'cash_account_id' => $account->id,
            'amount' => '50.25',
            'description' => 'Penerimaan penjualan.',
            'reference' => 'RCV-001',
        ])->assertRedirect(route('finance.receipts.index'));

        $this->assertSame('150.25', $account->fresh()->currentBalance());
        $this->assertDatabaseHas('cash_ledger_entries', [
            'cash_account_id' => $account->id,
            'entry_type' => 'credit',
            'amount' => '50.25',
            'reference' => 'RCV-001',
        ]);
        $this->assertSame(1, CashLedgerEntry::count());
    }

    /**
     * Memastikan transfer menulis dua sisi ledger dan menolak saldo tidak cukup.
     */
    public function test_transfer_updates_both_balances_atomically_and_rejects_negative_balance(): void
    {
        $finance = User::factory()->create(['role' => 'finance']);
        $source = $this->createAccount('500.00', 'Kas Sumber');
        $destination = $this->createAccount('100.00', 'Kas Tujuan');
        $this->assertTrue($source->fresh()->hasSufficientBalance('200.00'));

        $this->actingAs($finance)
            ->get(route('finance.transfers.index'))
            ->assertOk();

        $transferResponse = $this->post(route('finance.transfers.store'), [
            'source_account_id' => $source->id,
            'destination_account_id' => $destination->id,
            'amount' => '200.00',
            'reference' => 'TRF-001',
            'description' => 'Pemindahan dana.',
        ]);
        $transferResponse->assertSessionHasNoErrors()
            ->assertRedirect(route('finance.transfers.index'));

        $this->assertSame('300.00', $source->fresh()->currentBalance());
        $this->assertSame('300.00', $destination->fresh()->currentBalance());
        $this->assertSame(2, CashLedgerEntry::whereNotNull('cash_transfer_id')->count());
        $this->assertSame(1, CashLedgerEntry::where('cash_account_id', $source->id)->where('entry_type', 'debit')->count());
        $this->assertSame(1, CashLedgerEntry::where('cash_account_id', $destination->id)->where('entry_type', 'credit')->count());

        $this->post(route('finance.transfers.store'), [
            'source_account_id' => $source->id,
            'destination_account_id' => $destination->id,
            'amount' => '999.00',
        ])->assertSessionHasErrors('amount');

        $this->assertSame('300.00', $source->fresh()->currentBalance());
        $this->assertSame('300.00', $destination->fresh()->currentBalance());
        $this->assertSame(2, CashLedgerEntry::count());
    }

    /**
     * Memastikan peran selain Finance tidak dapat membuka transaksi kas.
     */
    public function test_non_finance_cannot_access_financial_transactions(): void
    {
        $requester = User::factory()->create(['role' => 'pemohon']);

        $this->actingAs($requester)
            ->get(route('finance.ledger.index'))
            ->assertForbidden();

        $anotherRequester = User::factory()->create(['role' => 'pemohon']);
        $expenseRequest = ExpenseRequest::create([
            'requester_id' => $anotherRequester->id,
            'expense_category_id' => ExpenseCategory::create(['name' => 'Role Check'])->id,
            'title' => 'Pengajuan pengguna lain',
            'description' => 'Uji pembatasan pemilik.',
            'amount' => '10.00',
            'status' => ExpenseRequest::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this->actingAs($requester)
            ->get(route('pemohon.requests.show', $expenseRequest))
            ->assertForbidden();
    }

    /**
     * Membuat akun kas aktif untuk pengujian transaksi.
     */
    private function createAccount(string $openingBalance, string $name = 'Akun Uji'): CashAccount
    {
        return CashAccount::create([
            'name' => $name,
            'account_type' => 'kas',
            'opening_balance' => $openingBalance,
            'is_active' => true,
        ]);
    }
}
