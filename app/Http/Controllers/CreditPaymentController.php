<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Models\CreditPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CreditPaymentController extends Controller
{
    /**
     * Display a listing of all credit payments.
     */
    public function index()
    {
        $payments = CreditPayment::with(['credit.client', 'performer'])
            ->latest('payment_date')
            ->paginate(20);

        return view('credit_payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new repayment for a specific credit.
     */
    public function create(Request $request, Credit $credit = null)
    {
        $selectedInstallmentId = $request->query('installment_id');

        // If credit is not passed via route, check if it's in the request (query string)
        if (!$credit && $request->has('credit_id')) {
            $credit = Credit::findOrFail($request->credit_id);
        }

        $user = Auth::user();

        // Control access to the specific credit
        if ($credit) {
            // Check if user is authorized to view/pay this credit
            if ($user->hasRole('client') && $credit->client_id !== $user->client_id) {
                abort(403, 'Accès non autorisé à ce dossier de crédit');
            }

            // Check if credit is repayable
            if (!in_array($credit->status, ['active', 'disbursed'])) {
                return redirect()->route('credits.show', $credit)->with('error', 'Ce crédit n\'est pas en cours de remboursement.');
            }

            $credit->load(['client', 'payments' => function($q) {
                $q->where('type', 'installment')->where('status', '!=', 'paid');
            }]);
        }

        // Filter valid credits list for the dropdown
        $query = Credit::whereIn('status', ['active', 'disbursed'])->with('client');
        
        // If client, restrict to their own credits
        if ($user->hasRole('client')) {
            $query->where('client_id', $user->client_id);
        }

        $credits = $query->get();

        return view('credits.remboursement', compact('credit', 'credits', 'selectedInstallmentId'));
    }

    /**
     * Store a newly created repayment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'credit_id' => 'required|exists:credits,id',
            'installment_id' => 'nullable|exists:credit_payments,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,orange_money,mtn_momo',
            'mobile_transaction_id' => 'required_if:payment_method,orange_money,mtn_momo|nullable|string|max:100',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $credit = Credit::findOrFail($validated['credit_id']);
        $user = Auth::user();

        // Check if credit is in a repayable state
        if (!in_array($credit->status, ['active', 'disbursed'])) {
            return back()->with('error', 'Ce crédit n\'est pas en cours de remboursement (Statut: ' . $credit->status . ')');
        }

        // Check authorization
        if ($user->hasRole('client') && $credit->client_id !== $user->client_id) {
            abort(403, 'Vous ne pouvez payer que vos propres crédits');
        }

        try {
            DB::transaction(function () use ($validated, $credit) {
                // 1. Record the actual payment
                CreditPayment::create([
                    'credit_id' => $credit->id,
                    'type' => 'payment',
                    'amount' => $validated['amount'],
                    'payment_method' => $validated['payment_method'],
                    'mobile_transaction_id' => $validated['mobile_transaction_id'] ?? null,
                    'payment_date' => $validated['payment_date'],
                    'notes' => $validated['notes'],
                    'performed_by' => Auth::id(),
                    'status' => 'paid',
                ]);

                // 2. Update installment status if linked
                if ($validated['installment_id']) {
                    $installment = CreditPayment::findOrFail($validated['installment_id']);
                    // Ensure installment belongs to the credit
                    if ($installment->credit_id !== $credit->id) {
                        throw new \Exception('L\'échéance ne correspond pas au crédit sélectionné');
                    }
                    
                    $installment->update([
                        'status' => $validated['amount'] >= $installment->amount ? 'paid' : 'partially_paid'
                    ]);
                }

                // 3. Update Credit balance
                $credit->increment('amount_paid', $validated['amount']);
                $newBalance = max(0, $credit->total_to_repay - $credit->amount_paid);
                $credit->update(['balance_remaining' => $newBalance]);

                // 4. Update Credit status if fully paid
                if ($credit->amount_paid >= $credit->total_to_repay) {
                    $credit->update(['status' => 'completed']);
                }

                // 5. If paid via cash/mobile money (external), we might want to log it in account interactions?
                // For now, simple credit tracking is sufficient.
            });

            return redirect()->route('credits.show', $credit)->with('success', 'Remboursement enregistré avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified credit payment.
     */
    public function show(CreditPayment $creditPayment)
    {
        $creditPayment->load(['credit.client', 'performer']);
        return view('credit_payments.show', compact('creditPayment'));
    }

    /**
     * Show the form for editing the specified credit payment.
     */
    public function edit(CreditPayment $creditPayment)
    {
        return view('credit_payments.edit', compact('creditPayment'));
    }

    /**
     * Update the specified credit payment in storage.
     */
    public function update(Request $request, CreditPayment $creditPayment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,orange_money,mtn_momo',
            'mobile_transaction_id' => 'required_if:payment_method,orange_money,mtn_momo|nullable|string|max:100',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $creditPayment->update($validated);

        return redirect()->route('credit-payments.show', $creditPayment)->with('success', 'Paiement mis à jour.');
    }

    /**
     * Remove the specified credit payment from storage.
     */
    public function destroy(CreditPayment $creditPayment)
    {
        $creditPayment->delete();
        return redirect()->route('credit-payments.index')->with('success', 'Paiement supprimé.');
    }
    /**
     * Generate and download PDF receipt.
     */
    public function downloadReceipt(CreditPayment $creditPayment)
    {
        $creditPayment->load(['credit.client', 'performer', 'credit.account']);
        
        $pdf = \PDF::loadView('credit_payments.receipt', compact('creditPayment'));
        $pdf->setPaper('a5');
        
        return $pdf->download('recu_paiement_' . $creditPayment->id . '.pdf');
    }
}
