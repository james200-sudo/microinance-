<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CreditPaymentController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Global Search API
Route::get('/api/search', [SearchController::class, 'search'])->middleware('auth')->name('api.search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// // Guest routes - Microfinance App
// Route::middleware('guest')->group(function () {
//     Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
//     Route::post('/login', [AuthController::class, 'login']);
    
//     Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
//     Route::post('/register', [AuthController::class, 'register']);
// });

// Authenticated routes - Microfinance App
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    // Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    // Clients management (restricted to admin, directeur, agent_credit)
    Route::resource('clients', ClientController::class)->middleware('role:admin,directeur,agent_credit');

    // Users & Roles management
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    
    // Accounts management
    Route::resource('accounts', AccountController::class);
    Route::post('accounts/{account}/fermer', [AccountController::class, 'fermer'])->name('accounts.fermer');
    Route::get('clients/{client}/accounts', [AccountController::class, 'index'])->name('accounts.client');
    Route::get('/api/clients/{client}/accounts', [AccountController::class, 'apiByClient'])->name('api.accounts.client');
    Route::get('clients/{client}/accounts/create', [AccountController::class, 'create'])->name('accounts.client.create');
    Route::post('clients/{client}/accounts', [AccountController::class, 'store'])->name('accounts.client.store');
    
    // Transactions management
    Route::resource('transactions', TransactionController::class, ['only' => ['index', 'create', 'show']]);
    Route::post('transactions/depot', [TransactionController::class, 'depot'])->name('transactions.depot');
    Route::post('transactions/retrait', [TransactionController::class, 'retrait'])->name('transactions.retrait');
    Route::post('transactions/transfert', [TransactionController::class, 'transfert'])->name('transactions.transfert');
    // Receipt (PDF) for a transaction
    Route::get('transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    
    // Credits management
    Route::get('credits/rembourser/{credit?}', [CreditPaymentController::class, 'create'])->name('credits.rembourser.create');
    Route::resource('credits', CreditController::class);
    Route::post('credits/{credit}/approuver', [CreditController::class, 'approuver'])->name('credits.approuver');
    Route::post('credits/{credit}/rejeter', [CreditController::class, 'rejeter'])->name('credits.rejeter');
    Route::post('credits/{credit}/verser', [CreditController::class, 'verserMontant'])->name('credits.verser');
    Route::post('credits/{credit}/toggle-status', [CreditController::class, 'toggleStatus'])->name('credits.toggle-status');
    Route::resource('credit-payments', CreditPaymentController::class);
    Route::get('credit-payments/{creditPayment}/receipt', [CreditPaymentController::class, 'downloadReceipt'])->name('credit-payments.receipt');
    Route::get('clients/{client}/credits/create', [CreditController::class, 'create'])->name('credits.client.create');
    Route::get('/credits/{credit}/pdf', [ClientController::class, 'downloadCreditPdf'])->name('credits.pdf');
    Route::get('/credits/{credit}/export', [ClientController::class, 'exportCredit'])->name('credits.export-detail');
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/clients', [ReportController::class, 'clientsReport'])->name('clients');
        Route::get('/transactions', [ReportController::class, 'transactionsReport'])->name('transactions');
        Route::get('/transactions/export-pdf', [ReportController::class, 'transactionsExportPdf'])->name('transactions.export-pdf');
        Route::get('/credits', [ReportController::class, 'creditsReport'])->name('credits');
        Route::get('/credits/export-pdf', [ReportController::class, 'creditsExportPdf'])->name('credits.export-pdf');
        Route::get('/portefeuille', [ReportController::class, 'portefeuilleReport'])->name('portefeuille');
    });

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

// Client Portal (for clients only) - Self-Service
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('/accounts', [ClientController::class, 'accounts'])->name('accounts');
    Route::get('/account/{account}', [ClientController::class, 'showAccount'])->name('account.show');
    // Account statement (PDF/CSV)
    Route::get('/account/{account}/statement', [ClientController::class, 'accountStatement'])->name('account.statement');
    Route::get('/credits/export', [ClientController::class, 'creditsExport'])->name('credits.export');
    
    // Deposits
    Route::get('/deposits', [ClientController::class, 'depositsForm'])->name('deposits');
    Route::post('/deposits', [ClientController::class, 'storeDeposit'])->name('deposits.store');
    
    // Withdrawals
    Route::get('/withdrawals', [ClientController::class, 'withdrawalsForm'])->name('withdrawals');
    Route::post('/withdrawals', [ClientController::class, 'storeWithdrawal'])->name('withdrawals.store');
    
    // Credits
    Route::get('/credits', [ClientController::class, 'credits'])->name('credits');
    Route::get('/credits/create', [ClientController::class, 'createCredit'])->name('credits.create');
    Route::post('/credits', [ClientController::class, 'storeCredit'])->name('credits.store');
    
    // Transaction History
    Route::get('/history', [ClientController::class, 'history'])->name('history');

    // Reports (Files)
    Route::get('/reports-files', [ClientController::class, 'reports'])->name('reports');
    Route::get('/reports-files/{filename}', [ClientController::class, 'downloadReport'])->name('reports.download');
});

require __DIR__.'/auth.php';
