<?php

namespace Tests\Feature\Admin;

// Menguji CRUD dan fitur pencarian master data ETHES GATE untuk administrator.

use App\Models\CashAccount;
use App\Models\Division;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan administrator dapat membuat, memperbarui, dan menghapus pengguna.
     */
    public function test_admin_can_manage_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $division = Division::create(['name' => 'Operasional']);
        $this->actingAs($admin);

        $this->get(route('admin.users.create'))->assertOk();
        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.test',
            'role' => 'pemohon',
            'division_id' => $division->id,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'baru@example.test')->firstOrFail();
        $this->assertNotSame('Password123!', $user->password);
        $this->assertSame($division->id, $user->division_id);
        $this->get(route('admin.users.index'))->assertOk()->assertSee('Pengguna Baru');
        $this->get(route('admin.users.edit', $user))->assertOk();

        $this->put(route('admin.users.update', $user), [
            'name' => 'Pengguna Diperbarui',
            'email' => 'baru@example.test',
            'role' => 'approver',
            'division_id' => '',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pengguna Diperbarui',
            'role' => 'approver',
            'division_id' => null,
        ]);

        $this->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Memastikan daftar pengguna dapat dicari, difilter, dan dipaginasi.
     */
    public function test_user_list_supports_search_role_filter_and_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        foreach (range(1, 12) as $number) {
            User::factory()->create([
                'name' => "Target Pemohon {$number}",
                'role' => 'pemohon',
            ]);
        }

        User::factory()->create([
            'name' => 'Pengguna Finance',
            'role' => 'finance',
        ]);

        $this->get(route('admin.users.index', ['search' => 'Target', 'role' => 'pemohon']))
            ->assertOk()
            ->assertSee('Target Pemohon 1')
            ->assertDontSee('Pengguna Finance')
            ->assertSee('page=2', false);

        $this->get(route('admin.users.index', ['search' => 'Target', 'role' => 'pemohon', 'page' => 2]))
            ->assertOk()
            ->assertSee('Target Pemohon 12');
    }

    /**
     * Memastikan daftar divisi dapat dicari dan membatasi hasil per halaman.
     */
    public function test_division_list_supports_search_and_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        foreach (range(1, 12) as $number) {
            Division::create(['name' => "Divisi Uji {$number}"]);
        }

        $this->get(route('admin.divisions.index', ['search' => 'Divisi Uji']))
            ->assertOk()
            ->assertSee('Divisi Uji 1')
            ->assertSee('page=2', false);

        $this->get(route('admin.divisions.index', ['search' => 'Divisi Uji', 'page' => 2]))
            ->assertOk()
            ->assertSee('Divisi Uji 12');
    }

    /**
     * Memastikan administrator dapat mengelola kategori dan mencari daftar.
     */
    public function test_admin_can_manage_and_search_expense_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('admin.expense-categories.create'))->assertOk();
        $this->post(route('admin.expense-categories.store'), [
            'name' => 'Transportasi',
            'description' => 'Biaya perjalanan',
        ])->assertRedirect(route('admin.expense-categories.index'));

        $category = ExpenseCategory::where('name', 'Transportasi')->firstOrFail();
        $this->get(route('admin.expense-categories.edit', $category))->assertOk();
        $this->put(route('admin.expense-categories.update', $category), [
            'name' => 'Perjalanan',
            'description' => 'Biaya perjalanan dinas',
        ])->assertRedirect(route('admin.expense-categories.index'));

        foreach (range(1, 11) as $number) {
            ExpenseCategory::create(['name' => "Kategori Uji {$number}"]);
        }

        $this->get(route('admin.expense-categories.index', ['search' => 'Kategori Uji']))
            ->assertOk()
            ->assertSee('Kategori Uji 1')
            ->assertSee('page=2', false)
            ->assertDontSee('Transportasi');

        $this->delete(route('admin.expense-categories.destroy', $category))
            ->assertRedirect(route('admin.expense-categories.index'));
        $this->assertDatabaseMissing('expense_categories', ['id' => $category->id]);
    }

    /**
     * Memastikan akun dapat dikelola, difilter, dan saldo negatif ditolak.
     */
    public function test_admin_can_manage_filter_and_validate_cash_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('admin.cash-accounts.create'))->assertOk();
        $this->post(route('admin.cash-accounts.store'), [
            'name' => 'Rekening Utama',
            'account_type' => 'bank',
            'bank_name' => 'Bank Contoh',
            'account_number' => '123456789',
            'opening_balance' => '150000.00',
            'is_active' => '1',
        ])->assertRedirect(route('admin.cash-accounts.index'));

        $account = CashAccount::where('name', 'Rekening Utama')->firstOrFail();
        $this->assertSame('150000.00', $account->opening_balance);
        $this->get(route('admin.cash-accounts.edit', $account))->assertOk();
        $this->put(route('admin.cash-accounts.update', $account), [
            'name' => 'Kas Utama',
            'account_type' => 'kas',
            'opening_balance' => '200000.00',
        ])->assertRedirect(route('admin.cash-accounts.index'));

        $this->assertDatabaseHas('cash_accounts', [
            'id' => $account->id,
            'account_type' => 'kas',
            'bank_name' => null,
            'account_number' => null,
            'opening_balance' => '200000.00',
            'is_active' => false,
        ]);

        $this->post(route('admin.cash-accounts.store'), [
            'name' => 'Akun Bersaldo Negatif',
            'account_type' => 'kas',
            'opening_balance' => '-1',
        ])->assertSessionHasErrors('opening_balance');

        foreach (range(1, 11) as $number) {
            CashAccount::create([
                'name' => "Akun Bank {$number}",
                'account_type' => 'bank',
                'account_number' => "900000{$number}",
                'bank_name' => 'Bank Uji',
                'opening_balance' => 0,
                'is_active' => true,
            ]);
        }

        $this->get(route('admin.cash-accounts.index', [
            'account_type' => 'bank',
            'status' => 'aktif',
            'search' => 'Akun Bank',
        ]))->assertOk()
            ->assertSee('Akun Bank 1')
            ->assertSee('page=2', false)
            ->assertDontSee('Kas Utama');

        $this->delete(route('admin.cash-accounts.destroy', $account))
            ->assertRedirect(route('admin.cash-accounts.index'));
        $this->assertDatabaseMissing('cash_accounts', ['id' => $account->id]);
    }

    /**
     * Memastikan pengguna non-admin tidak dapat mengakses master data.
     */
    public function test_non_admin_cannot_access_master_data(): void
    {
        $user = User::factory()->create(['role' => 'pemohon']);

        $this->actingAs($user)
            ->get(route('admin.expense-categories.index'))
            ->assertForbidden();
    }

    /**
     * Memastikan semua halaman Admin memakai navigasi lengkap dengan penanda aktif.
     */
    public function test_admin_navigation_is_consistent_and_marks_current_page_active(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $pages = [
            'admin.dashboard',
            'admin.users.index',
            'admin.divisions.index',
            'admin.expense-categories.index',
            'admin.cash-accounts.index',
            'admin.ledger.index',
            'admin.audit-trail.index',
        ];

        $navigationRoutes = [
            'admin.dashboard',
            'admin.users.index',
            'admin.divisions.index',
            'admin.expense-categories.index',
            'admin.cash-accounts.index',
            'admin.ledger.index',
            'admin.audit-trail.index',
        ];

        foreach ($pages as $page) {
            $response = $this->get(route($page))
                ->assertOk()
                ->assertSee('ETHES GATE')
                ->assertSee('CASH MANAGEMENT SYSTEM');

            foreach ($navigationRoutes as $navigationRoute) {
                $response->assertSee('href="' . route($navigationRoute) . '"', false);
            }

            $response->assertSee(
                'href="' . route($page) . '" class="active"',
                false
            );
        }
    }
}
