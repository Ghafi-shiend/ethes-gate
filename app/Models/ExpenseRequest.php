<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExpenseRequest extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_REVISION_REQUESTED = 'revision_requested';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PAID = 'paid';

    // Kolom pengajuan yang diisi oleh pemohon atau proses sistem.
    protected $fillable = [
        'requester_id',
        'division_id',
        'expense_category_id',
        'title',
        'description',
        'amount',
        'status',
        'submitted_at',
    ];

    // Mengubah nilai uang dan tanggal menjadi format yang sesuai.
    protected $casts = [
        'amount' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    // Mengambil pemohon yang membuat pengajuan.
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    // Mengambil kategori pengeluaran.
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    // Mengambil divisi pengajuan.
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    // Mengambil seluruh riwayat perubahan dan keputusan pengajuan.
    public function histories(): HasMany
    {
        return $this->hasMany(ExpenseRequestHistory::class)->oldest();
    }

    // Mengambil pembayaran pengajuan bila sudah dibayar.
    public function payment(): HasOne
    {
        return $this->hasOne(ExpensePayment::class)
            ->whereNotNull('active_expense_request_id')
            ->whereNull('cancelled_at');
    }

    // Mengambil seluruh pembayaran untuk mempertahankan riwayat pembayaran ulang.
    public function payments(): HasMany
    {
        return $this->hasMany(ExpensePayment::class);
    }
}
