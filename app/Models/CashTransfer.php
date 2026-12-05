<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashTransfer extends Model
{
    // Kolom transfer yang dibuat bersamaan dengan dua baris ledger.
    protected $fillable = [
        'source_account_id',
        'destination_account_id',
        'transferred_by',
        'amount',
        'reference',
        'description',
        'transferred_at',
    ];

    // Mengubah jumlah dan waktu transfer menjadi tipe yang sesuai.
    protected $casts = [
        'amount' => 'decimal:2',
        'transferred_at' => 'datetime',
    ];

    // Mengambil akun sumber transfer.
    public function sourceAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class, 'source_account_id');
    }

    // Mengambil akun tujuan transfer.
    public function destinationAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class, 'destination_account_id');
    }

    // Mengambil kedua catatan ledger transfer.
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(CashLedgerEntry::class);
    }
}
