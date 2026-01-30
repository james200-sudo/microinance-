@extends('layouts.app')

@section('title', 'Historique des Mouvements Financiers')

@section('content')
    <div class="space-y-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Transactions</span>
                        <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Relevé de Compte</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Historique Complet</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1 uppercase tracking-widest">Visualisez l'intégralité de
                        vos opérations</p>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="window.print()"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Imprimer Relevé
                    </button>
                </div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="bg-white rounded-xl p-8 shadow-lg border border-gray-100">
            <form method="GET" action="{{ route('client.history') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label for="type"
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Type
                        d'opération</label>
                    <div class="relative">
                        <select id="type" name="type"
                            class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer">
                            <option value="">Tous les types</option>
                            <option value="depot" {{ request('type') == 'depot' ? 'selected' : '' }}>Dépôts</option>
                            <option value="retrait" {{ request('type') == 'retrait' ? 'selected' : '' }}>Retraits</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="status"
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">État de
                        validation</label>
                    <div class="relative">
                        <select id="status" name="status"
                            class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer">
                            <option value="">Tous les statuts</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Validées
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente
                            </option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="date_from"
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Depuis le</label>
                    <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"
                        class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                        class="w-full h-12 bg-blue-600 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-blue-700 transition-all shadow-md active:scale-95">
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        {{-- Transactions Table --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Référence
                            </th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nature
                                Transaction</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date & Heure
                            </th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">État</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                Montant</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($transactions as $transaction)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-xs font-bold text-gray-400 font-mono tracking-tighter bg-gray-50 px-2 py-1 rounded border border-gray-100">
                                        #{{ substr($transaction->transaction_number ?? $transaction->id, 0, 8) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        <div @class([
                                            'w-8 h-8 rounded-lg flex items-center justify-center text-sm shadow-sm',
                                            'bg-emerald-50 text-emerald-600' => $transaction->type === 'deposit',
                                            'bg-rose-50 text-rose-600' => $transaction->type === 'withdrawal',
                                            'bg-blue-50 text-blue-600' => !in_array($transaction->type, [
                                                'deposit',
                                                'withdrawal',
                                            ]),
                                        ])>
                                            @if ($transaction->type === 'deposit')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path d="M19 14l-7 7-7-7m14-8l-7 7-7-7" stroke-width="3"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path d="M5 10l7-7 7 7M5 19l7-7 7 7" stroke-width="3"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800 capitalize">
                                                {{ str_replace('_', ' ', $transaction->type) }}</p>
                                            <p class="text-[10px] font-bold text-gray-400 font-mono">
                                                {{ $transaction->account->numero_compte }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-600">
                                    {{ $transaction->created_at->format('d/m/Y') }}
                                    <span
                                        class="text-[10px] text-gray-300 ml-1 font-bold">{{ $transaction->created_at->format('H:i') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $sClass = match ($transaction->status) {
                                            'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'rejected' => 'bg-red-50 text-red-600 border-red-100',
                                            default => 'bg-gray-50 text-gray-500 border-gray-100',
                                        };
                                    @endphp
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border {{ $sClass }}">
                                        {{ $transaction->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span @class([
                                        'text-base font-black tracking-tight',
                                        'text-emerald-600' => $transaction->type === 'deposit',
                                        'text-rose-600' => $transaction->type !== 'deposit',
                                    ])>
                                        {{ $transaction->type === 'deposit' ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', ' ') }}
                                        <span class="text-[10px] text-gray-300 ml-0.5">XAF</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex justify-end gap-2">
                                        @can('view', $transaction)
                                            <a href="{{ route('transactions.show', $transaction) }}"
                                                class="px-2 py-1.5 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all">
                                                Détails
                                            </a>
                                        @endcan
                                        @can('receipt', $transaction)
                                            <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
                                                class="px-2 py-1.5 bg-blue-600 text-white hover:bg-blue-700 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all shadow-sm">
                                                Reçu
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="p-4 bg-gray-50 rounded-full text-gray-200">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Aucune
                                            transaction trouvée</p>
                                        <a href="{{ route('client.history') }}"
                                            class="text-[10px] font-bold text-blue-600 uppercase tracking-widest hover:underline">Réinitialiser
                                            les filtres</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="px-8 py-6 border-t border-gray-100 bg-gray-50">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
