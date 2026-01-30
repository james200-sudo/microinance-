<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(?Client $client = null): View
    {
        if ($client) {
            $accounts = $client->accounts()->paginate(10);
        } else {
            $accounts = Account::with('client')->paginate(10);
        }
        
        return view('accounts.index', compact('client', 'accounts'));
    }

    public function apiByClient(Client $client)
    {
        return response()->json($client->accounts()->where('is_active', true)->get());
    }

    public function create(?Client $client = null): View
    {
        $clients = $client ? null : Client::where('is_active', true)->orderBy('last_name')->get();
        return view('accounts.create', compact('client', 'clients'));
    }

    public function store(Request $request, ?Client $client = null)
    {
        $validated = $request->validate([
            'client_id' => ['required_without:client', 'exists:clients,id'],
            'account_type' => ['required', 'in:epargne,courant'],
            'interest_rate' => ['required_if:account_type,epargne', 'nullable', 'numeric', 'min:0', 'max:100'],
            'overdraft_limit' => ['required_if:account_type,courant', 'nullable', 'numeric', 'min:0'],
        ]);

        $clientId = $client ? $client->id : $validated['client_id'];
        
        $account = Account::create([
            'client_id' => $clientId,
            'numero_compte' => Account::generateAccountNumber(), // Assuming static method exists or handled in booted
            'account_type' => $validated['account_type'],
            'interest_rate' => $validated['interest_rate'] ?? 0,
            'overdraft_limit' => $validated['overdraft_limit'] ?? 0,
            'balance' => 0,
            'opened_at' => now(),
            'is_active' => true,
        ]);

        return redirect()->route('accounts.show', $account)->with('success', 'Compte créé avec succès');
    }

    public function show(Account $account): View
    {
        $account->load(['transactions' => function ($query) {
            $query->latest()->take(20);
        }]);

        // dd($account);
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account): View
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'interest_rate' => ['numeric', 'min:0', 'max:100'],
            'overdraft_limit' => ['numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $account->update($validated);

        return redirect()->route('accounts.show', $account)->with('success', 'Compte mis à jour avec succès');
    }

    public function fermer(Account $account)
    {
        if ($account->balance != 0) {
            return back()->with('error', 'Impossible de fermer un compte avec un solde non nul');
        }

        $account->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'Compte fermé avec succès');
    }
}
