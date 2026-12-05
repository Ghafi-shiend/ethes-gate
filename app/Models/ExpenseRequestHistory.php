<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseRequestHistory extends Model
{
    // Kolom riwayat proses pengajuan.
    protected $fillable = [
        'expense_request_id',
        'actor_id',
        'action',
        'notes',
    ];

    // Mengambil pengajuan yang dicatat.
    public function expenseRequest(): BelongsTo
    {
        return $this->belongsTo(ExpenseRequest::class);
    }

    // Mengambil pengguna yang melakukan tindakan, bila masih tersedia.
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
