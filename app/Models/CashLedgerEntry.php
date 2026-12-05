<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CashLedgerEntry extends Model
{
    // Kolom ledger yang hanya ditulis oleh proses transaksi keuangan.
    protected $fillable = [
        'cash_account_id',
        'actor_id',
        'expense_request_id',
        'expense_payment_id',
        'reversal_of_ledger_entry_id',
        'cash_receipt_id',
        'cash_transfer_id',
        'entry_type',
        'amount',
        'description',
        'reference',
        'posted_at',
    ];

    // Mengubah nilai dan waktu pencatatan menjadi tipe yang sesuai.
    protected $casts = [
        'amount' => 'decimal:2',
        'posted_at' => 'datetime',
    ];

    // Mengambil akun kas atau bank yang berubah.
    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    // Mengambil pengguna yang mencatat transaksi.
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    // Mengambil pengajuan yang menjadi sumber transaksi.
    public function expenseRequest(): BelongsTo
    {
        return $this->belongsTo(ExpenseRequest::class);
    }

    // Mengambil pembayaran terkait.
    public function payment(): BelongsTo
    {
        return $this->belongsTo(ExpensePayment::class, 'expense_payment_id');
    }

    // Mengambil penerimaan terkait.
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(CashReceipt::class, 'cash_receipt_id');
    }

    // Mengambil transfer terkait.
    public function transfer(): BelongsTo
    {
        return $this->belongsTo(CashTransfer::class, 'cash_transfer_id');
    }

    // Mengambil mutasi pembalik yang merujuk ke entri ledger ini.
    public function reversalEntry(): HasOne
    {
        return $this->hasOne(self::class, 'reversal_of_ledger_entry_id');
    }
}
