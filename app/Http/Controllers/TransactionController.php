<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['account', 'agent'])
            ->latest()
            ->paginate(20);
        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $accounts = Account::with('client')->where('is_active', true)->get();
        return view('transactions.create', compact('accounts'));
    }

    public function depot(Request $request, TransactionService $transactionService)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'montant' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,orange_money,mtn_momo',
            'mobile_transaction_id' => 'required_if:payment_method,orange_money,mtn_momo|nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $this->authorize('deposit', \App\Models\Transaction::class);
            $account = Account::findOrFail($validated['account_id']);
            $transactionService->depot(
                $account, 
                $validated['montant'], 
                $validated['payment_method'],
                $validated['mobile_transaction_id'] ?? null,
                $validated['description'] ?? null
            );

            return redirect()->route('transactions.index')->with('success', 'Dépôt effectué avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function retrait(Request $request)
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'montant' => ['required', 'numeric', 'min:0.01'],
            'moyen_paiement' => ['required', 'in:cash,orange_money,mtn_momo'],
            'mobile_transaction_id' => 'required_if:moyen_paiement,orange_money,mtn_momo|nullable|string|max:100',
            'description' => ['nullable', 'string'],
        ]);

        try {
            $this->authorize('withdraw', \App\Models\Transaction::class);
            DB::transaction(function () use ($validated) {
                $account = Account::findOrFail($validated['account_id']);

                if (!$account->canWithdraw($validated['montant'])) {
                    throw new \Exception('Solde insuffisant');
                }

                $transaction = Transaction::create([
                    'transaction_number' => Transaction::generateTransactionNumber(),
                    'account_id' => $account->id,
                    'transaction_type' => 'retrait',
                    'amount' => $validated['montant'],
                    'payment_method' => $validated['moyen_paiement'],
                    'mobile_transaction_id' => $validated['mobile_transaction_id'] ?? null,
                    'balance_before' => $account->balance,
                    'balance_after' => $account->balance - $validated['montant'],
                    'status' => 'completed',
                    'description' => $validated['description'],
                    'performed_by' => auth()->id(),
                ]);

                $account->decrement('balance', $validated['montant']);
            });

            return redirect()->route('transactions.index')
                ->with('success', 'Retrait effectué avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function transfert(Request $request)
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'account_destinataire_id' => ['required', 'different:account_id', 'exists:accounts,id'],
            'montant' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
        ]);

        try {
            $this->authorize('create', \App\Models\Transaction::class);
            DB::transaction(function () use ($validated) {
                $accountSource = Account::findOrFail($validated['account_id']);
                $accountDest = Account::findOrFail($validated['account_destinataire_id']);

                if (!$accountSource->canWithdraw($validated['montant'])) {
                    throw new \Exception('Solde insuffisant pour le transfert');
                }

                $numeroTransaction = Transaction::generateTransactionNumber();

                // Transaction de sortie
                Transaction::create([
                    'transaction_number' => $numeroTransaction,
                    'account_id' => $accountSource->id,
                    'recipient_account_id' => $accountDest->id,
                    'transaction_type' => 'transfert',
                    'amount' => $validated['montant'],
                    'payment_method' => 'transfert_interne',
                    'status' => 'completed',
                    'description' => $validated['description'],
                    'performed_by' => auth()->id(),
                ]);

                $accountSource->decrement('balance', $validated['montant']);
                $accountDest->increment('balance', $validated['montant']);
            });

            return redirect()->route('transactions.index')
                ->with('success', 'Transfert effectué avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['account.client', 'accountDestinataire', 'agent']);
        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        // Authorization: ensure the current user can view/print this transaction
        $this->authorize('receipt', $transaction);

        $transaction->load(['account.client', 'agent']);

        $pdf = Pdf::loadView('transactions.receipt', compact('transaction'));
        $pdf->setPaper('a5');

        return $pdf->download('recu-' . $transaction->transaction_number . '.pdf');
    }
}
