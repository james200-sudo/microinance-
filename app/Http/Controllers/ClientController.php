<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Account;
use App\Models\Credit;
use App\Models\Transaction;
use App\Models\User;
use App\Http\Requests\StoreClientRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        // Authorization via policy
        $this->authorize('create', Client::class);

        $validated = $request->validated();
        $validated['account_number'] = Client::generateAccountNumber();
        $validated['created_by'] = Auth::id();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('clients/photos', 'public');
            $validated['photo_path'] = $path;
        }

        $client = Client::create($validated);

        return redirect()->route('clients.show', $client)->with('success', 'Client créé avec succès');
    }

    public function show(Client $client): View
    {
        $client->load(['accounts', 'documents', 'credits']);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'region' => 'nullable|string|max:100',
            'activity_type' => 'required|in:commerce,agriculture,autre',
            'activity_description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('clients/photos', 'public');
            $validated['photo_path'] = $path;
        }

        $client->update($validated);

        return redirect()->route('clients.show', $client)->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès');
    }

    /**
     * ========================================
     * CLIENT PORTAL METHODS (Self-Service)
     * ========================================
     */

    /**
     * Client Dashboard - Vue d'ensemble des comptes
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        $clientId = $user->client_id;
        
        $accounts = Account::where('client_id', $clientId)->get();
        $recentTransactions = Transaction::whereHas('account', function($query) use ($clientId) {
            $query->where('client_id', $clientId);
        })->latest()->limit(10)->get();
        $credits = Credit::where('client_id', $clientId)->latest()->limit(5)->get();

        return view('client.dashboard', compact('accounts', 'recentTransactions', 'credits'));
    }

    /**
     * Display client accounts list
     */
    public function accounts(): View
    {
        $user = Auth::user();
        $clientId = $user->client_id;
        $accounts = Account::where('client_id', $clientId)->with('transactions')->get();
        return view('client.accounts', compact('accounts'));
    }

    /**
     * Display single account details
     */
    public function showAccount(Account $account): View
    {
        // Check if user owns this account
        if ($account->client_id !== Auth::user()->client_id) {
            abort(403, 'Accès non autorisé');
        }

        $transactions = $account->transactions()->latest()->paginate(20);

        return view('client.account-show', compact('account', 'transactions'));
    }

    /**
     * Display deposits form
     */
    public function depositsForm(): View
    {
        $user = Auth::user();
        $accounts = Account::where('client_id', $user->client_id)->get();

        return view('client.deposits', compact('accounts'));
    }

    /**
     * Store a deposit
     */
    public function storeDeposit(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1000',
            'method' => 'required|in:mobile_money,cash,bank_transfer,check',
            'description' => 'nullable|string|max:500',
            'mobile_number' => 'required_if:method,mobile_money|nullable|string',
            'provider' => 'required_if:method,mobile_money|nullable|string',
            'agree_terms' => 'required|boolean',
        ]);

        $account = Account::findOrFail($validated['account_id']);

        // Check if user owns this account
        if ($account->client_id !== Auth::user()->client_id) {
            abort(403, 'Accès non autorisé');
        }

        // Check authorization
        $this->authorize('deposit', $account);

        // Calculate fee
        $fee = $this->calculateDepositFee($validated['amount'], $validated['method']);

        // Create transaction
        $transaction = Transaction::create([
            'account_id' => $account->id,
            'type' => 'deposit',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? 'Dépôt via ' . $validated['method'],
            'balance_before' => $account->balance,
            'balance_after' => $account->balance + $validated['amount'],
            'status' => 'pending', // Will be completed after mobile money confirmation
            'processed_by' => Auth::id(),
            'reference_number' => 'DEP' . date('YmdHis') . rand(1000, 9999),
            'notes' => json_encode([
                'method' => $validated['method'],
                'mobile_number' => $validated['mobile_number'] ?? null,
                'provider' => $validated['provider'] ?? null,
                'fee' => $fee,
            ]),
        ]);

        // Update account balance
        $account->update(['balance' => $account->balance + $validated['amount']]);

        return redirect()->route('client.account.show', $account)
                       ->with('success', 'Dépôt effectué avec succès. Référence: ' . $transaction->reference_number);
    }

    /**
     * Display withdrawals form
     */
    public function withdrawalsForm(): View
    {
        $user = Auth::user();
        $accounts = Account::where('client_id', $user->client_id)->get();

        return view('client.withdrawal', compact('accounts'));
    }

    /**
     * Store a withdrawal
     */
    public function storeWithdrawal(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:1000',
            'method' => 'required|in:mobile_money,cash,bank_transfer',
            'description' => 'nullable|string|max:500',
            'mobile_number' => 'required_if:method,mobile_money|nullable|string',
            'agree_terms' => 'required|boolean',
        ]);

        $account = Account::findOrFail($validated['account_id']);

        // Check if user owns this account
        if ($account->client_id !== Auth::user()->client_id) {
            abort(403, 'Accès non autorisé');
        }

        // Check authorization
        $this->authorize('withdraw', $account);

        // Check sufficient balance
        if ($account->balance < $validated['amount']) {
            return back()->withErrors(['amount' => 'Solde insuffisant pour cette opération']);
        }

        // Calculate fee
        $fee = $this->calculateWithdrawalFee($validated['amount'], $validated['method']);

        // Create transaction
        $transaction = Transaction::create([
            'account_id' => $account->id,
            'type' => 'withdrawal',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? 'Retrait via ' . $validated['method'],
            'balance_before' => $account->balance,
            'balance_after' => $account->balance - $validated['amount'],
            'status' => 'pending',
            'processed_by' => Auth::id(),
            'reference_number' => 'WIT' . date('YmdHis') . rand(1000, 9999),
            'notes' => json_encode([
                'method' => $validated['method'],
                'mobile_number' => $validated['mobile_number'] ?? null,
                'fee' => $fee,
            ]),
        ]);

        // Update account balance
        $account->update(['balance' => $account->balance - $validated['amount']]);

        return redirect()->route('client.account.show', $account)
                       ->with('success', 'Retrait demandé avec succès. Référence: ' . $transaction->reference_number);
    }

    /**
     * Display credits list
     */
    public function credits(): View
    {
        $user = Auth::user();
        $credits = Credit::where('client_id', $user->client_id)->latest()->paginate(10);

        return view('client.credits', compact('credits'));
    }

    /**
     * Export client credits as CSV
     */
    /**
     * Export client credits as Excel/CSV
     */
    /**
     * Export client credits as PDF (formerly Excel/CSV)
     */
    public function creditsExport()
    {
        $user = Auth::user();
        $client = $user->client;
        $credits = Credit::where('client_id', $user->client_id)->with('account')->latest()->get();

        $pdf = Pdf::loadView('client.credits-list-pdf', compact('client', 'credits'));
        return $pdf->download('mes_credits_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Display create credit form
     */
    public function createCredit(): View
    {
        $accounts = Account::all();
        return view('client.credit-request',compact('accounts'));
    }

    /**
     * Store new credit request
     */
    public function storeCredit(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:10000|max:10000000',
            'duration_months' => 'required|integer|min:1|max:60',
            'purpose' => 'required|string|max:255',
            'documents' => 'nullable|array',
            'agree_terms' => 'required|boolean',
        ]);

        $user = Auth::user();

        // Ensure user owns the account
        $account = Account::findOrFail($validated['account_id']);
        if ($account->client_id !== $user->client_id) {
            abort(403, 'Accès non autorisé');
        }

        // Calculation logic (same as simulator)
        $amount = (float) $validated['amount'];
        $months = (int) $validated['duration_months'];
        $interestRate = 12.5; // Default rate for online requests
        
        $monthlyRate = ($interestRate / 100) / 12;
        
        if ($monthlyRate == 0) {
             $monthlyPayment = $amount / $months;
        } else {
             $monthlyPayment = ($amount * $monthlyRate * pow(1 + $monthlyRate, $months)) / 
                               (pow(1 + $monthlyRate, $months) - 1);
        }
        
        $monthlyPayment = round($monthlyPayment);
        $totalToRepay = $monthlyPayment * $months;

        // Create credit request
        $credit = Credit::create([
            'credit_number' => Credit::generateCreditNumber(),
            'client_id' => $user->client_id,
            'account_id' => $validated['account_id'],
            'amount' => $amount,
            'duration_months' => $months,
            'interest_rate' => $interestRate,
            'monthly_payment' => $monthlyPayment,
            'total_to_repay' => $totalToRepay,
            'balance_remaining' => $totalToRepay,
            'purpose' => $validated['purpose'],
            'status' => 'pending',
            'requested_by' => $user->id,
            'requested_at' => now(),
            'documents_submitted' => $validated['documents'] ?? [],
        ]);

        return redirect()->route('client.credits')
                       ->with('success', 'Demande de crédit soumise avec succès. Référence: ' . $credit->credit_number);
    }

    /**
     * Display transaction history
     */
    public function history(): View
    {
        $user = Auth::user();
        $clientId = $user->client_id;
        $transactions = Transaction::whereHas('account', function($query) use ($clientId) {
            $query->where('client_id', $clientId);
        })->latest()->paginate(20);

        return view('client.history', compact('transactions'));
    }

    /**
     * Download credit report as PDF
     */
    /**
     * Download credit report as PDF
     */
    public function downloadCreditPdf(Credit $credit)
    {
        $user = Auth::user();

        // Authorization: Client owner OR Staff
        $isOwner = $user->client_id === $credit->client_id;
        $isStaff = $user->hasRole(['admin', 'directeur', 'agent_credit']);

        if (!$isOwner && !$isStaff) {
            abort(403, 'Accès non autorisé');
        }

        $credit->load(['client', 'account']);
        $schedule = $credit->payments()->where('type', 'installment')->orderBy('numero_echeance')->get();

        $pdf = Pdf::loadView('client.credit-pdf', compact('credit', 'schedule'));
        return $pdf->download('Fiche_Credit_' . $credit->credit_number . '.pdf');
    }

    /**
     * Export specific credit details
     */
    public function exportCredit(Credit $credit)
    {
        $user = Auth::user();

        // Authorization: Client owner OR Staff
        $isOwner = $user->client_id === $credit->client_id;
        $isStaff = $user->hasRole(['admin', 'directeur', 'agent_credit']);

        if (!$isOwner && !$isStaff) {
            abort(403, 'Accès non autorisé');
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\CreditDetailExport($credit), 
            'credit_' . $credit->credit_number . '_' . date('Ymd_His') . '.xlsx'
        );
    }

    /**
     * Generate account statement as PDF or CSV for the authenticated client
     */
    public function accountStatement(Account $account, Request $request)
    {
        // Ensure the authenticated user owns the account
        if ($account->client_id !== Auth::user()->client_id) {
            abort(403, 'Accès non autorisé');
        }

        // Authorization via policy
        $this->authorize('viewTransactionHistory', $account);

        $format = $request->query('format', 'pdf');

        if ($format === 'excel' || $format === 'csv') {
            $ext = $format === 'csv' ? 'csv' : 'xlsx';
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\ClientAccountStatementExport(
                    $account, 
                    $request->query('from'), 
                    $request->query('to')
                ), 
                'releve_' . ($account->numero_compte ?? $account->id) . '_' . date('Ymd_His') . '.' . $ext
            );
        }

        $from = $request->query('from');
        $to = $request->query('to');

        $transactionsQuery = $account->transactions()->latest();

        if ($from) {
            $transactionsQuery->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $transactionsQuery->whereDate('created_at', '<=', $to);
        }

        $transactions = $transactionsQuery->get();

        $pdf = Pdf::loadView('client.account-statement', compact('account', 'transactions'));
        return $pdf->download('releve-' . ($account->numero_compte ?? $account->id) . '.pdf');
    }

    /**
     * Calculate withdrawal fee
     */
    private function calculateWithdrawalFee(float $amount, string $method): float
    {
        $rates = [
            'mobile_money' => 0.015,  // 1.5%
            'cash' => 0.01,           // 1%
            'bank_transfer' => 0.005, // 0.5%
        ];

        $rate = $rates[$method] ?? 0.01;
        return round($amount * $rate / 100) * 100; // Round to nearest 100
    }

    /**
     * Display available reports from storage
     */
    public function reports()
    {
        $files = [];
        // Ensure directory exists
        if (!\Illuminate\Support\Facades\Storage::exists('reports')) {
            \Illuminate\Support\Facades\Storage::makeDirectory('reports');
        }

        $allFiles = \Illuminate\Support\Facades\Storage::files('reports');
        
        foreach($allFiles as $file) {
            $files[] = [
                'filename' => basename($file),
                'name' => str_replace(['_', '-'], ' ', pathinfo($file, PATHINFO_FILENAME)),
                'size' => $this->formatSize(\Illuminate\Support\Facades\Storage::size($file)),
                'date' => date('d/m/Y H:i', \Illuminate\Support\Facades\Storage::lastModified($file)),
            ];
        }

        return view('client.reports', compact('files'));
    }

    /**
     * Download a report file
     */
    public function downloadReport($filename)
    {
        // Sanitize filename to prevent directory traversal
        $filename = basename($filename);
        $path = 'reports/' . $filename;

        if (!\Illuminate\Support\Facades\Storage::exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return \Illuminate\Support\Facades\Storage::download($path);
    }

    private function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }

        return $bytes;
    }
}
