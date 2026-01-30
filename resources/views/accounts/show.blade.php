@extends('layouts.app')

@section('title', 'Détails Compte - EMF')
@section('page-title', 'Compte ' . $account->account_number)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Account Info Card -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Informations du Compte</h2>
                <span
                    class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $account->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $account->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Propriétaire</p>
                    <a href="{{ route('clients.show', $account->client) }}"
                        class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                        {{ $account->client->first_name }} {{ $account->client->last_name }}
                    </a>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Type de Compte</p>
                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($account->account_type) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Solde Actuel</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($account->balance, 0, ',', ' ') }} XAF</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Date d'ouverture</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $account->created_at->format('d/m/Y') }}</p>
                </div>
                @if ($account->account_type == 'epargne')
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Taux d'intérêt</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $account->interest_rate }}%</p>
                    </div>
                @endif
                @if ($account->account_type == 'courant')
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Découvert Autorisé</p>
                        <p class="text-lg font-semibold text-gray-900">
                            {{ number_format($account->overdraft_limit, 0, ',', ' ') }} XAF</p>
                    </div>
                @endif
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('accounts.edit', $account) }}"
                    class="px-4 py-2 text-sm font-medium text-white bg-orange-500 rounded-lg hover:bg-orange-600 transition-colors shadow-sm">
                    Modifier
                </a>
                @if ($account->is_active)
                    <form action="{{ route('accounts.fermer', $account) }}" method="POST"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir fermer ce compte ?');">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                            Fermer le compte
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold mb-4">Opérations Rapides</h3>
            <div class="space-y-3">
                <!-- Buttons -->
                <div class="flex gap-3">
                    @can('deposit', \App\Models\Transaction::class)
                        <button type="button" onclick="toggleDeposit()"
                            class="flex-1 inline-flex justify-center items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Dépôt
                        </button>
                    @endcan

                    @can('withdraw', \App\Models\Transaction::class)
                        <button type="button" onclick="toggleWithdraw()"
                            class="flex-1 inline-flex justify-center items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Retrait
                        </button>
                    @endcan
                </div>

                <!-- Deposit Form (hidden by default) -->
                @can('deposit', \App\Models\Transaction::class)
                    <div id="depositForm" class="hidden bg-gray-50 p-4 rounded-md border border-gray-100">
                        <form action="{{ route('transactions.depot') }}" method="POST">
                        @csrf
                        <input type="hidden" name="account_id" value="{{ $account->id }}">
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Montant</label>
                            <input name="montant" type="number" step="0.01" min="1" required
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Description (optionnel)</label>
                            <input name="description" type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="toggleDeposit()"
                                class="px-4 py-2 bg-white border rounded-md text-sm">Annuler</button>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm">Confirmer Dépôt</button>
                        </div>
                    </form>
                        </form>
                    </div>
                @endcan

                <!-- Withdraw Form (hidden by default) -->
                @can('withdraw', \App\Models\Transaction::class)
                    <div id="withdrawForm" class="hidden bg-gray-50 p-4 rounded-md border border-gray-100">
                        <form action="{{ route('transactions.retrait') }}" method="POST">
                        @csrf
                        <input type="hidden" name="account_id" value="{{ $account->id }}">
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Montant</label>
                            <input name="montant" type="number" step="0.01" min="0.01" required
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Moyen de paiement</label>
                            <select name="moyen_paiement" required
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="cash">Espèces</option>
                                <option value="orange_money">Orange Money</option>
                                <option value="mtn_money">MTN Mobile Money</option>
                                <option value="virement_bancaire">Virement bancaire</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Description (optionnel)</label>
                            <input name="description" type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="toggleWithdraw()"
                                class="px-4 py-2 bg-white border rounded-md text-sm">Annuler</button>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm">Confirmer Retrait</button>
                        </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>

        @push('scripts')
            <script>
                function toggleDeposit() {
                    const df = document.getElementById('depositForm');
                    const wf = document.getElementById('withdrawForm');
                    if (df.classList.contains('hidden')) {
                        df.classList.remove('hidden');
                        wf.classList.add('hidden');
                        df.querySelector('input[name="montant"]').focus();
                    } else {
                        df.classList.add('hidden');
                    }
                }

                function toggleWithdraw() {
                    const df = document.getElementById('depositForm');
                    const wf = document.getElementById('withdrawForm');
                    if (wf.classList.contains('hidden')) {
                        wf.classList.remove('hidden');
                        df.classList.add('hidden');
                        wf.querySelector('input[name="montant"]').focus();
                    } else {
                        wf.classList.add('hidden');
                    }
                }
            </script>
        @endpush
    </div>

    <!-- Transactions History -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h2 class="text-lg font-bold text-gray-800">Historique des Transactions</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Solde
                            Après</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($account->transactions as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $transaction->transaction_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                @if ($transaction->type == 'depot')
                                    <span class="text-green-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                        </svg>
                                        Dépôt
                                    </span>
                                @elseif($transaction->type == 'retrait')
                                    <span class="text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                        </svg>
                                        Retrait
                                    </span>
                                @else
                                    {{ ucfirst($transaction->transaction_type) }}
                                @endif
                            </td>
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $transaction->type == 'depot' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type == 'retrait' ? '-' : '+' }}
                                {{ number_format($transaction->amount, 0, ',', ' ') }} XAF
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ number_format($transaction->balance_after, 0, ',', ' ') }} XAF
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Aucune transaction récente
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
