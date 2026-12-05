<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class CashAccount extends Model
{
    use HasFactory;

    // Kolom akun kas dan bank yang boleh diisi melalui formulir.
    protected $fillable = [
        'name',
        'account_type',
        'account_number',
        'bank_name',
        'opening_balance',
        'is_active',
    ];

    // Mengubah nilai aktif dan saldo awal menjadi tipe data yang sesuai.
    protected $casts = [
        'opening_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Mengambil seluruh baris ledger akun ini.
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(CashLedgerEntry::class);
    }

    // Menghitung saldo aktual dari saldo awal dan seluruh catatan ledger.
    public function currentBalance(): string
    {
        $balance = DB::table('cash_accounts')
            ->where('cash_accounts.id', $this->id)
            ->selectRaw(
                "opening_balance
                + COALESCE((SELECT SUM(amount) FROM cash_ledger_entries WHERE cash_account_id = cash_accounts.id AND entry_type = 'credit'), 0)
                - COALESCE((SELECT SUM(amount) FROM cash_ledger_entries WHERE cash_account_id = cash_accounts.id AND entry_type = 'debit'), 0)
                AS current_balance"
            )
            ->value('current_balance');

        $parts = explode('.', (string) $balance, 2);
        $fraction = str_pad(substr($parts[1] ?? '', 0, 2), 2, '0');

        return $parts[0].'.'.$fraction;
    }

    // Memastikan saldo akun cukup tanpa memakai perhitungan pecahan float di PHP.
    public function hasSufficientBalance(string $amount): bool
    {
        return DB::table('cash_accounts')
            ->where('cash_accounts.id', $this->id)
            ->whereRaw(
                "opening_balance
                + COALESCE((SELECT SUM(amount) FROM cash_ledger_entries WHERE cash_account_id = cash_accounts.id AND entry_type = 'credit'), 0)
                - COALESCE((SELECT SUM(amount) FROM cash_ledger_entries WHERE cash_account_id = cash_accounts.id AND entry_type = 'debit'), 0)
                >= CAST(? AS DECIMAL(15, 2))",
                [$amount]
            )
            ->exists();
    }
}