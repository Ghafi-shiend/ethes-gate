<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CashReceipt extends Model
{
    // Kolom penerimaan kas yang disimpan bersama catatan ledger.
    protected $fillable = [
        'cash_account_id',
        'received_by',
        'amount',
        'description',
        'reference',
        'received_at',
    ];

    // Mengubah jumlah dan waktu penerimaan menjadi tipe yang sesuai.
    protected $casts = [
        'amount' => 'decimal:2',
        'received_at' => 'datetime',
    ];

    // Mengambil akun penerima dana.
    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    // Mengambil catatan ledger penerimaan.
    public function ledgerEntry(): HasOne
    {
        return $this->hasOne(CashLedgerEntry::class);
    }
}
