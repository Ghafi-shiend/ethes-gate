
<?php

use Illuminate\Support\Facades\Route;

// Import Controller Dashboard Admin.
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CashAccountController;
use App\Http\Controllers\Admin\AuditTrailController;

// Import Controller CRUD Divisi.
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\ExpenseCategoryController;
// Import Controller CRUD Pengguna.
use App\Http\Controllers\Admin\UserController;

// Import Controller Approver.
use App\Http\Controllers\Approver\ExpenseApprovalController;

// Import Controller Finance.
use App\Http\Controllers\Finance\CashLedgerController;
use App\Http\Controllers\Finance\CashReceiptController;
use App\Http\Controllers\Finance\CashTransferController;
use App\Http\Controllers\Finance\DashboardController as FinanceDashboardController;
use App\Http\Controllers\Finance\ExpensePaymentController;

// Import Controller Pemohon.
use App\Http\Controllers\Pemohon\ExpenseRequestController;

// Import Controller Profil.
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes ETHES GATE
|--------------------------------------------------------------------------
*/

// Menampilkan landing page sebelum pengguna masuk.
Route::get('/', function () {
    return view('welcome');
});

// Semua halaman berikut hanya dapat diakses pengguna yang sudah login.
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Umum
    |--------------------------------------------------------------------------
    */

    // Mengarahkan pengguna ke dashboard berdasarkan role.
    Route::get('/dashboard', function () {

        $user = auth()->user();

        switch ($user->role) {

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'pemohon':
                return redirect()->route('pemohon.dashboard');

            case 'approver':
                return redirect()->route('approver.dashboard');

            case 'finance':
                return redirect()->route('finance.dashboard');

            default:
                abort(403, 'Role pengguna tidak dikenali.');
        }

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Dashboard Admin dan Master Data
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin.
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Audit Trail.
            Route::get('/audit-trail', [AuditTrailController::class, 'index'])
                ->name('audit-trail.index');

            // Buku Kas untuk Admin.
            Route::get('/ledger', [CashLedgerController::class, 'index'])
                ->name('ledger.index');

            // CRUD Data Pengguna.
            Route::resource('users', UserController::class)
                ->except(['show'])
                ->names('users');

            // CRUD Data Divisi.
            Route::resource('divisions', DivisionController::class)
                ->except(['show'])
                ->names('divisions');

            // CRUD Kategori Pengeluaran.
            Route::resource('expense-categories', ExpenseCategoryController::class)
                ->except(['show'])
                ->names('expense-categories');

            // CRUD Akun Kas dan Bank.
            Route::resource('cash-accounts', CashAccountController::class)
                ->except(['show'])
                ->names('cash-accounts');

        });


    /*
    |--------------------------------------------------------------------------
    | Pengelolaan Profil
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Dashboard Pemohon
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:pemohon'])
        ->prefix('pemohon')
        ->name('pemohon.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return redirect()->route('pemohon.requests.index');
            })->name('dashboard');

            Route::resource('requests', ExpenseRequestController::class)
                ->except(['destroy'])
                ->parameters(['requests' => 'expenseRequest'])
                ->names('requests');

        });


    /*
    |--------------------------------------------------------------------------
    | Dashboard Approver
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:approver'])
        ->prefix('approver')
        ->name('approver.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return redirect()->route('approver.requests.index');
            })->name('dashboard');

            Route::get('/requests', [ExpenseApprovalController::class, 'index'])
                ->name('requests.index');

            Route::get('/requests/{expenseRequest}', [ExpenseApprovalController::class, 'show'])
                ->name('requests.show');

            Route::post('/requests/{expenseRequest}/approve', [ExpenseApprovalController::class, 'approve'])
                ->name('requests.approve');

            Route::post('/requests/{expenseRequest}/reject', [ExpenseApprovalController::class, 'reject'])
                ->name('requests.reject');

            Route::post('/requests/{expenseRequest}/return', [ExpenseApprovalController::class, 'returnForRevision'])
                ->name('requests.return');

        });


    /*
    |--------------------------------------------------------------------------
    | Dashboard Finance
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:finance'])
        ->prefix('finance')
        ->name('finance.')
        ->group(function () {

            Route::get('/dashboard', [FinanceDashboardController::class, 'index'])
                ->name('dashboard');

            // Pembayaran pengajuan.
            Route::get('/payments', [ExpensePaymentController::class, 'index'])
                ->name('payments.index');

            Route::post('/payments/{expenseRequest}', [ExpensePaymentController::class, 'store'])
                ->name('payments.store');

            Route::post('/payments/{expensePayment}/cancel', [ExpensePaymentController::class, 'cancel'])
                ->name('payments.cancel');

            // Kas masuk.
            Route::get('/receipts', [CashReceiptController::class, 'index'])
                ->name('receipts.index');

            Route::post('/receipts', [CashReceiptController::class, 'store'])
                ->name('receipts.store');

            // Transfer antar akun.
            Route::get('/transfers', [CashTransferController::class, 'index'])
                ->name('transfers.index');

            Route::post('/transfers', [CashTransferController::class, 'store'])
                ->name('transfers.store');

            // Cash Ledger untuk Finance.
            Route::get('/ledger', [CashLedgerController::class, 'index'])
                ->name('ledger.index');

        });

});

// Route autentikasi Laravel Breeze.
require __DIR__.'/auth.php';