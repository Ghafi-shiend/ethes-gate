<?php

namespace Tests\Feature;

use App\Models\CashAccount;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_master_data_changes_are_logged_once_without_passwords(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('admin.divisions.store'), ['name' => 'Operasional'])
            ->assertRedirect(route('admin.divisions.index'));
        $division = \App\Models\Division::where('name', 'Operasional')->firstOrFail();
        $this->put(route('admin.divisions.update', $division), ['name' => 'Operasional Baru']);
        $this->delete(route('admin.divisions.destroy', $division));

        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Audit',
            'email' => 'audit-user@example.test',
            'role' => 'pemohon',
            'password' => 'SecretPassword123!',
            'password_confirmation' => 'SecretPassword123!',
        ]);
        $user = User::where('email', 'audit-user@example.test')->firstOrFail();
        $this->put(route('admin.users.update', $user), [
            'name' => 'Pengguna Audit Baru',
            'email' => 'audit-user@example.test',
            'role' => 'approver',
            'password' => '',
            'password_confirmation' => '',
        ]);
        $this->delete(route('admin.users.destroy', $user));

        $this->post(route('admin.expense-categories.store'), ['name' => 'Perjalanan']);
        $category = ExpenseCategory::where('name', 'Perjalanan')->firstOrFail();
        $this->put(route('admin.expense-categories.update', $category), ['name' => 'Perjalanan Dinas']);
        $this->delete(route('admin.expense-categories.destroy', $category));

        $this->post(route('admin.cash-accounts.store'), [
            'name' => 'Bank Operasional',
            'account_type' => 'bank',
            'bank_name' => 'Bank Uji',
            'account_number' => '1234567890',
            'opening_balance' => '0.00',
            'is_active' => '1',
        ]);
        $cashAccount = CashAccount::where('name', 'Bank Operasional')->firstOrFail();
        $this->put(route('admin.cash-accounts.update', $cashAccount), [
            'name' => 'Kas Operasional',
            'account_type' => 'kas',
            'opening_balance' => '0.00',
            'is_active' => '1',
        ]);
        $this->delete(route('admin.cash-accounts.destroy', $cashAccount));

        $expectedActivities = [
            'division.created',
            'division.updated',
            'division.deleted',
            'user.created',
            'user.updated',
            'user.deleted',
            'expense_category.created',
            'expense_category.updated',
            'expense_category.deleted',
            'cash_account.created',
            'cash_account.updated',
            'cash_account.deleted',
        ];

        foreach ($expectedActivities as $activity) {
            $this->assertLoggedActivity($activity, $admin);
        }
        $this->assertSame(12, \App\Models\AuditLog::count());

        $this->assertStringNotContainsString(
            'SecretPassword123!',
            \App\Models\AuditLog::query()->pluck('description')->implode(' ')
        );
    }

    public function test_requester_submission_is_logged_with_requester_as_actor(): void
    {
        $requester = User::factory()->create(['role' => 'pemohon']);
        $category = ExpenseCategory::create(['name' => 'Operasional']);

        $this->actingAs($requester)
            ->post(route('pemohon.requests.store'), [
                'expense_category_id' => $category->id,
                'title' => 'Pengeluaran Perjalanan',
                'description' => 'Perjalanan dinas.',
                'amount' => '125000.00',
            ])
            ->assertRedirect(route('pemohon.requests.index'));

        $this->assertLoggedActivity('expense_request.submitted', $requester);
        $this->assertSame(1, \App\Models\AuditLog::count());
        $this->assertStringContainsString(
            'Pengajuan pengeluaran #'.ExpenseRequest::firstOrFail()->id,
            \App\Models\AuditLog::firstOrFail()->description
        );
    }

    public function test_approver_decisions_are_logged_once_for_each_action(): void
    {
        $approver = User::factory()->create(['role' => 'approver']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $category = ExpenseCategory::create(['name' => 'Operasional']);
        $requests = collect(['approve', 'reject', 'return'])->map(function ($action) use ($requester, $category) {
            return ExpenseRequest::create([
                'requester_id' => $requester->id,
                'expense_category_id' => $category->id,
                'title' => "Pengajuan {$action}",
                'description' => 'Pengujian audit.',
                'amount' => '100.00',
                'status' => ExpenseRequest::STATUS_PENDING,
                'submitted_at' => now(),
            ]);
        });

        $this->actingAs($approver);
        $this->post(route('approver.requests.approve', $requests[0]), ['notes' => 'OK.'])
            ->assertRedirect(route('approver.requests.index'));
        $this->post(route('approver.requests.reject', $requests[1]), ['notes' => 'Tidak sesuai.'])
            ->assertRedirect(route('approver.requests.index'));
        $this->post(route('approver.requests.return', $requests[2]), ['notes' => 'Mohon revisi.'])
            ->assertRedirect(route('approver.requests.index'));

        foreach ([
            'expense_request.approved',
            'expense_request.rejected',
            'expense_request.returned',
        ] as $activity) {
            $this->assertLoggedActivity($activity, $approver);
        }
        $this->assertSame(3, \App\Models\AuditLog::count());
    }

    public function test_finance_transactions_are_logged_once_with_finance_as_actor(): void
    {
        $finance = User::factory()->create(['role' => 'finance']);
        $requester = User::factory()->create(['role' => 'pemohon']);
        $category = ExpenseCategory::create(['name' => 'Operasional']);
        $source = CashAccount::create([
            'name' => 'Kas Sumber',
            'account_type' => 'kas',
            'opening_balance' => '500.00',
            'is_active' => true,
        ]);
        $destination = CashAccount::create([
            'name' => 'Kas Tujuan',
            'account_type' => 'kas',
            'opening_balance' => '100.00',
            'is_active' => true,
        ]);
        $expenseRequest = ExpenseRequest::create([
            'requester_id' => $requester->id,
            'expense_category_id' => $category->id,
            'title' => 'Pembelian perlengkapan',
            'description' => 'Permintaan pembayaran.',
            'amount' => '125.00',
            'status' => ExpenseRequest::STATUS_APPROVED,
            'submitted_at' => now(),
        ]);

        $this->actingAs($finance)
            ->post(route('finance.payments.store', $expenseRequest), [
                'cash_account_id' => $source->id,
                'reference' => 'PAY-AUDIT-001',
            ])->assertRedirect(route('finance.payments.index'));
        $payment = ExpensePayment::where('expense_request_id', $expenseRequest->id)->firstOrFail();

        $this->post(route('finance.payments.cancel', $payment), [
            'cancellation_reason' => 'Pembayaran perlu dibatalkan.',
        ])->assertRedirect(route('finance.payments.index'));

        $this->post(route('finance.receipts.store'), [
            'cash_account_id' => $source->id,
            'amount' => '50.00',
            'description' => 'Penerimaan dana.',
        ])->assertRedirect(route('finance.receipts.index'));

        $this->post(route('finance.transfers.store'), [
            'source_account_id' => $source->id,
            'destination_account_id' => $destination->id,
            'amount' => '200.00',
            'description' => 'Transfer saldo.',
        ])->assertRedirect(route('finance.transfers.index'));

        foreach ([
            'expense_payment.paid',
            'expense_payment.cancelled',
            'cash_receipt.created',
            'cash_transfer.created',
        ] as $activity) {
            $this->assertLoggedActivity($activity, $finance);
        }
        $this->assertSame(4, \App\Models\AuditLog::count());
    }

    private function assertLoggedActivity(string $activity, User $actor): void
    {
        $log = \App\Models\AuditLog::where('activity', $activity)->first();
        $this->assertNotNull($log, "Missing audit activity: {$activity}");

        $this->assertSame($actor->id, $log->user_id);
        $this->assertSame('127.0.0.1', $log->ip_address);
        $this->assertNotEmpty($log->description);
        $this->assertNotNull($log->created_at);
    }
}
