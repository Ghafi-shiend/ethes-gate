<?php

namespace App\Services;

use App\Models\ExpensePayment;

class MonthlyPaymentSummary
{
    /**
     * Menghitung pembayaran aktif, pembatalan, dan pengeluaran bersih bulan berjalan.
     */
    public function currentMonth(): array
    {
        $awalBulan = now()->startOfMonth();
        $awalBulanBerikutnya = $awalBulan->copy()->addMonthNoOverflow()->startOfMonth();

        $pembayaranAktif = ExpensePayment::query()
            ->whereNotNull('active_expense_request_id')
            ->whereNull('cancelled_at')
            ->where('paid_at', '>=', $awalBulan)
            ->where('paid_at', '<', $awalBulanBerikutnya);

        $pembatalan = ExpensePayment::query()
            ->whereNotNull('cancelled_at')
            ->where('cancelled_at', '>=', $awalBulan)
            ->where('cancelled_at', '<', $awalBulanBerikutnya);

        $nominalPembayaranAktif = (clone $pembayaranAktif)->sum('amount');

        return [
            'jumlah_pembayaran_aktif' => (clone $pembayaranAktif)->count(),
            'nominal_pembayaran_aktif' => $nominalPembayaranAktif,
            'jumlah_pembatalan' => (clone $pembatalan)->count(),
            'nominal_pembatalan' => (clone $pembatalan)->sum('amount'),
            'pengeluaran_bersih' => $nominalPembayaranAktif,
        ];
    }
}
