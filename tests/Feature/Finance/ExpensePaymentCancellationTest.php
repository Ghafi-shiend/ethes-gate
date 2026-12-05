<?php

namespace Tests\Feature\Finance;

// Menguji pembatalan pembayaran, mutasi pembalik, pembayaran ulang, dan atomicity.

use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\User;
use App\Services\CashTransactionService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExpensePaymentCancellationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan pembatalan mengkredit akun dan mempertahankan dua baris ledger.
     */
    public function test_cancellation_creates_reversal_and_keeps_original_payment_and_ledger(): void
    {
        $context = $this->createContext();
        $payment = $this->makePayment($context, 'PAY-001');
        $account = $context['account'];

        $this->assertSame('375000.00', $account->fresh()->currentBalance());
        $this->get(route('finance.payments.index'))
            ->assertOk()
            ->assertSee('>Batalkan</button>', false)
            ->assertSee('Alasan pembatalan wajib diisi');

        $this->actingAs($context['finance'])
            ->post(route('finance.payments.cancel', $payment), [
                'cancellation_reason' => 'Pembayaran salah akun.',
            ])
            ->assertRedirect(route('finance.payments.index'))
            ->assertSessionHasNoErrors();

        $payment->refresh();
        $originalEntry = CashLedgerEntry::where('expense_payment_id', $payment->id)->firstOrFail();
        $reversalEntry = CashLedgerEntry::where('reversal_of_ledger_entry_id', $originalEntry->id)->firstOrFail();

        $this->assertSame('debit', $originalEntry->entry_type);
        $this->assertSame('credit', $reversalEntry->entry_type);
        $this->assertSame($payment->amount, $reversalEntry->amount);
        $this->assertSame($payment->cash_account_id, $reversalEntry->cash_account_id);
        $this->assertSame('PAY-001', $payment->reference);
        $this->assertNotNull($payment->cancelled_at);
        $this->assertSame($context['finance']->id, $payment->cancelled_by);
        $this->assertSame('Pembayaran salah akun.', $payment->cancellation_reason);
        $this->assertNull($payment->active_expense_request_id);
        $this->assertSame(1, ExpensePayment::where('expense_request_id', $context['request']->id)->count());
        $this->assertSame(2, CashLedgerEntry::where('expense_request_id', $context['request']->id)->count());
        $this->assertSame('500000.00', $account->fresh()->currentBalance());
        $this->assertSame(
            ExpenseRequest::STATUS_APPROVED,
            $context['request']->fresh()->status
        );

        $this->get(route('finance.payments.index'))
            ->assertOk()
            ->assertSee('Dibatalkan')
            ->assertSee('Pembayaran salah akun.')
            ->assertDontSee('>Batalkan</button>', false);
    }

    /**
     * Memastikan alasan wajib dan pembayaran yang sama hanya bisa dibatalkan sekali.
     */
    public function test_cancellation_requires_reason_and_rejects_a_second_attempt(): void
    {
        $context = $this->createContext();
        $payment = $this->makePayment($context, 'PAY-002');

        $this->actingAs($context['finance'])
            ->post(route('finance.payments.cancel', $payment), [])
            ->assertSessionHasErrors('cancellation_reason');

        $this->assertNull($payment->fresh()->cancelled_at);
        $this->assertSame(1, CashLedgerEntry::where('expense_payment_id', $payment->id)->count());

        $this->post(route('finance.payments.cancel', $payment), [
            'cancellation_reason' => 'Transaksi dibatalkan.',
        ])->assertRedirect(route('finance.payments.index'));

        $this->post(route('finance.payments.cancel', $payment), [
            'cancellation_reason' => 'Percobaan pembatalan kedua.',
        ])->assertSessionHasErrors('payment');

        $this->assertSame(1, ExpensePayment::where('id', $payment->id)->count());
        $this->assertSame(1, CashLedgerEntry::where('reversal_of_ledger_entry_id', $payment->ledgerEntry->id)->count());
        $this->assertSame('500000.00', $context['account']->fresh()->currentBalance());
    }

    /**
     * Memastikan pengguna tanpa role Finance tidak dapat membatalkan pembayaran.
     */
    public function test_non_finance_user_cannot_cancel_a_payment(): void
    {
        $context = $this->createContext();
        $payment = $this->makePayment($context, 'PAY-003');
        $requester = User::factory()->create(['role' => 'pemohon']);

        $this->actingAs($requester)
            ->post(route('finance.payments.cancel', $payment), [
                'cancellation_reason' => 'Tidak berwenang.',
            ])
            ->assertForbidden();

        $this->assertNull($payment->fresh()->cancelled_at);
        $this->assertSame(1, CashLedgerEntry::where('expense_payment_id', $payment->id)->count());
    }

    /**
     * Memastikan pembayaran ulang membuat riwayat baru dengan referensi baru.
     */
    public function test_cancelled_request_can_be_paid_again_with_a_new_reference(): void
    {
        $context = $this->createContext();
        $firstPayment = $this->makePayment($context, 'PAY-004');

        $this->actingAs($context['finance'])
            ->post(route('finance.payments.cancel', $firstPayment), [
                'cancellation_reason' => 'Perlu diproses ulang.',
            ])
            ->assertRedirect(route('finance.payments.index'));

        $this->post(route('finance.payments.store', $context['request']), [
            'cash_account_id' => $context['account']->id,
        ])->assertSessionHasErrors('reference');

        $this->post(route('finance.payments.store', $context['request']), [
            'cash_account_id' => $context['account']->id,
            'reference' => 'PAY-004',
        ])->assertSessionHasErrors('reference');

        $secondPaymentResponse = $this->post(route('finance.payments.store', $context['request']), [
            'cash_account_id' => $context['account']->id,
            'reference' => 'PAY-005',
        ]);
        $secondPaymentResponse->assertRedirect(route('finance.payments.index'))
            ->assertSessionHasNoErrors();

        $firstPayment->refresh();
        $secondPayment = ExpensePayment::where('expense_request_id', $context['request']->id)
            ->where('reference', 'PAY-005')
            ->firstOrFail();

        $this->assertSame(2, ExpensePayment::where('expense_request_id', $context['request']->id)->count());
        $this->assertNotNull($firstPayment->cancelled_at);
        $this->assertNull($secondPayment->cancelled_at);
        $this->assertSame($context['request']->id, $secondPayment->active_expense_request_id);
        $this->assertSame(1, ExpensePayment::where('active_expense_request_id', $context['request']->id)->count());
        $this->assertSame(3, CashLedgerEntry::where('expense_request_id', $context['request']->id)->count());
        $this->assertSame('375000.00', $context['account']->fresh()->currentBalance());
        $this->assertSame(ExpenseRequest::STATUS_PAID, $context['request']->fresh()->status);
    }

    /**
     * Memastikan constraint database menolak dua pembayaran aktif untuk satu pengajuan.
     */
    public function test_database_allows_only_one_active_payment_per_request(): void
    {
        $context = $this->createContext();
        $payment = $this->makePayment($context, 'PAY-006');

        try {
            DB::table('expense_payments')->insert([
                'expense_request_id' => $context['request']->id,
                'active_expense_request_id' => $context['request']->id,
                'cash_account_id' => $context['account']->id,
                'paid_by' => $context['finance']->id,
                'amount' => '125000.00',
                'reference' => 'PAY-DUPLICATE',
                'paid_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->fail('Database menerima dua pembayaran aktif untuk satu pengajuan.');
        } catch (QueryException $exception) {
            $this->assertSame(1, ExpensePayment::where('active_expense_request_id', $context['request']->id)->count());
        }

        $this->assertNotNull($payment->fresh()->active_expense_request_id);
    }

    /**
     * Memastikan kegagalan sesudah penulisan mutasi membatalkan seluruh perubahan.
     */
    public function test_failure_during_cancellation_rolls_back_ledger_and_payment_status(): void
    {
        $context = $this->createContext();
        $payment = $this->makePayment($context, 'PAY-007');

        DB::statement("
            CREATE TRIGGER fail_payment_cancellation_history
            BEFORE INSERT ON expense_request_histories
            WHEN NEW.action = 'payment_cancelled'
            BEGIN
                SELECT RAISE(ABORT, 'Simulasi kegagalan pembatalan');
            END
        ");

        try {
            app(CashTransactionService::class)->cancelPayment(
                $payment,
                $context['finance'],
                'Uji rollback transaksi.'
            );
            $this->fail('Pembatalan seharusnya gagal saat riwayat tidak dapat ditulis.');
        } catch (QueryException $exception) {
            $this->assertNull($payment->fresh()->cancelled_at);
            $this->assertNotNull($payment->fresh()->active_expense_request_id);
            $this->assertSame(ExpenseRequest::STATUS_PAID, $context['request']->fresh()->status);
            $this->assertSame(1, CashLedgerEntry::where('expense_payment_id', $payment->id)->count());
            $this->assertSame(0, CashLedgerEntry::whereNotNull('reversal_of_ledger_entry_id')->count());
            $this->assertSame('375000.00', $context['account']->fresh()->currentBalance());
        } finally {
            DB::statement('DROP TRIGGER IF EXISTS fail_payment_cancellation_history');
        }
    }

    /**
     * Menyiapkan Finance, pengajuan disetujui, dan akun untuk skenario pembayaran.
     */
    private function createContext(): array
    {
        $finance = User::factory()->create(['role' => 'finance']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $category = ExpenseCategory::create(['name' => 'Operasional']);
        $account = CashAccount::create([
            'name' => 'Kas Pembayaran',
            'account_type' => 'kas',
            'opening_balance' => '500000.00',
            'is_active' => true,
        ]);
        $request = ExpenseRequest::create([
            'requester_id' => $requester->id,
            'expense_category_id' => $category->id,
            'title' => 'Pembelian perlengkapan',
            'description' => 'Pengajuan untuk pengujian pembatalan.',
            'amount' => '125000.00',
            'status' => ExpenseRequest::STATUS_APPROVED,
            'submitted_at' => now(),
        ]);

        return compact('finance', 'requester', 'category', 'account', 'request');
    }

    /**
     * Membayar pengajuan melalui endpoint Finance dan mengembalikan record baru.
     */
    private function makePayment(array $context, string $reference): ExpensePayment
    {
        $this->actingAs($context['finance'])
            ->post(route('finance.payments.store', $context['request']), [
                'cash_account_id' => $context['account']->id,
                'reference' => $reference,
            ])
            ->assertRedirect(route('finance.payments.index'))
            ->assertSessionHasNoErrors();

        return ExpensePayment::where('expense_request_id', $context['request']->id)
            ->where('reference', $reference)
            ->firstOrFail();
    }
}
