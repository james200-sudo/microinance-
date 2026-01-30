@extends('layouts.app')

@section('title', 'Détails du Compte')

@section('header')
    <div class="flex items-center space-x-4">
        <a href="{{ route('client.accounts') }}" class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="font-bold text-2xl text-gray-800">{{ $account->account_number ?? $account->numero_compte }}</h2>
            <p class="text-gray-600 text-sm mt-1">{{ ucfirst($account->account_type) }}</p>
        </div>
    </div>
@endsection

@section('content')
    {{-- Account Summary --}}
    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl shadow-lg p-8 text-white mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm mb-2">Solde disponible</p>
                <p class="text-4xl font-bold">{{ number_format($account->balance, 0, ',', ' ') }} <span
                        class="text-xl text-blue-100">XAF</span></p>
            </div>
            <div class="text-right">
                <p class="text-blue-100 text-sm mb-2">Statut</p>
                <span class="px-3 py-1 bg-white bg-opacity-20 rounded-full text-sm font-medium">
                    {{ $account->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <a href="{{ route('client.deposits') }}"
            class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200 hover:border-green-500 hover:shadow-md transition-all group">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Déposer</p>
                    <p class="text-xs text-gray-500">Effectuer un dépôt</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-gray-400 group-hover:text-green-600 transition-colors" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>

        <a href="{{ route('client.withdrawals') }}"
            class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200 hover:border-red-500 hover:shadow-md transition-all group">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-colors">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Retirer</p>
                    <p class="text-xs text-gray-500">Effectuer un retrait</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-gray-400 group-hover:text-red-600 transition-colors" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>

    {{-- Transactions List --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">Historique des Transactions</h3>
        </div>

        @if ($transactions->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <p class="text-gray-500">Aucune transaction sur ce compte</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($transactions as $transaction)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transaction->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $typeColors = [
                                            'depot' => 'bg-green-100 text-green-800',
                                            'retrait' => 'bg-red-100 text-red-800',
                                            'transfert' => 'bg-blue-100 text-blue-800',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $typeColors[$transaction->transaction_type] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($transaction->transaction_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $transaction->description ?? '-' }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $transaction->transaction_type === 'depot' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->transaction_type === 'depot' ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', ' ') }}
                                    XAF
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $transaction->status === 'pending' ? 'En attente' : ($transaction->status === 'completed' ? 'Complété' : 'Rejeté') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @can('receipt', $transaction)
                                        <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
                                            class="inline-flex items-center px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                                            Reçu
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
