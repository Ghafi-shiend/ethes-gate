<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExpensePayment extends Model
{
    // Kolom pembayaran yang hanya dibuat oleh proses pembayaran.
    protected $fillable = [
        'expense_request_id',
        'active_expense_request_id',
        'cash_account_id',
        'paid_by',
        'amount',
        'reference',
        'paid_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    // Mengubah jumlah dan waktu pembayaran menjadi tipe yang sesuai.
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Mengambil pengajuan yang dibayar.
    public function expenseRequest(): BelongsTo
    {
        return $this->belongsTo(ExpenseRequest::class);
    }

    // Mengambil akun yang digunakan untuk membayar.
    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    // Mengambil catatan ledger pembayaran.
    public function ledgerEntry(): HasOne
    {
        return $this->hasOne(CashLedgerEntry::class);
    }

    // Mengambil pengguna yang membatalkan pembayaran.
    public function cancellationActor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}
