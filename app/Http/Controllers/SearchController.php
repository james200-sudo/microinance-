<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'clients' => [],
                'accounts' => [],
                'transactions' => []
            ]);
        }

        // Search Clients
        $clients = Client::where(function($q) use ($query) {
                $q->where('first_name', 'LIKE', "%{$query}%")
                  ->orWhere('last_name', 'LIKE', "%{$query}%")
                  ->orWhere('phone', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('cni_number', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($client) {
                return [
                    'id' => $client->id,
                    'first_name' => $client->first_name,
                    'last_name' => $client->last_name,
                    'full_name' => $client->full_name,
                    'phone' => $client->phone,
                    'email' => $client->email,
                ];
            });

        // Search Accounts
        $accounts = Account::with('client')
            ->where(function($q) use ($query) {
                $q->where('account_number', 'LIKE', "%{$query}%")
                  ->orWhere('numero_compte', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($account) {
                return [
                    'id' => $account->id,
                    'account_number' => $account->account_number ?? $account->numero_compte,
                    'balance' => $account->balance,
                    'client_name' => $account->client->full_name ?? 'N/A',
                ];
            });

        // Search Transactions
        $transactions = Transaction::where(function($q) use ($query) {
                $q->where('transaction_number', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($transaction) {
                return [
                    'id' => $transaction->id,
                    'transaction_number' => $transaction->transaction_number,
                    'transaction_type' => $transaction->transaction_type,
                    'amount' => $transaction->amount,
                    'date' => $transaction->created_at->format('d/m/Y'),
                ];
            });

        return response()->json([
            'clients' => $clients,
            'accounts' => $accounts,
            'transactions' => $transactions
        ]);
    }
}
