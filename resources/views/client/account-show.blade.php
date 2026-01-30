@extends('layouts.app')

@section('title', 'Détails du Compte - ' . $account->numero_compte)

@section('content')
    <div class="space-y-8">
        {{-- Navigation & Summary Header --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <a href="{{ route('client.accounts') }}"
                        class="h-12 w-12 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-400 hover:text-blue-600 hover:bg-white hover:border-blue-100 transition-all active:scale-95 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">{{ $account->account_type }}</span>
                            <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Consultation
                                Compte</span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">{{ $account->numero_compte }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex flex-col items-end">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">État du Compte</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span @class([
                                'w-2 h-2 rounded-full',
                                'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]' =>
                                    $account->is_active,
                                'bg-rose-500' => !$account->is_active,
                            ])></span>
                            <span
                                class="text-sm font-bold text-gray-700">{{ $account->is_active ? 'Opérationnel' : 'Suspendu' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Account Hero Card --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div
                class="p-8 md:p-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-8 bg-gradient-to-br from-gray-900 to-slate-800 relative group">
                <div
                    class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5 pointer-events-none">
                </div>

                <div class="relative z-10 space-y-6">
                    <div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-2">Solde Actuel</p>
                        <p class="text-5xl md:text-6xl font-black text-white tracking-tighter">
                            {{ number_format($account->balance, 0, ',', ' ') }}
                            <span class="text-xl text-gray-500 ml-1 font-bold tracking-normal italic">XAF</span>
                        </p>
                    </div>
                </div>

                <div class="relative z-10 flex flex-wrap gap-4 w-full md:w-auto">
                    <a href="{{ route('client.deposits', ['account_id' => $account->id]) }}"
                        class="flex-1 md:flex-none inline-flex items-center justify-center px-8 py-4 bg-blue-600 text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg active:scale-95 group/btn">
                        Dépôt Automatique
                        <svg class="w-4 h-4 ml-2 group-hover:translate-y-0.5 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 14l-7 7-7-7m14-8l-7 7-7-7" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </a>
                    <a href="{{ route('client.withdrawals', ['account_id' => $account->id]) }}"
                        class="flex-1 md:flex-none inline-flex items-center justify-center px-8 py-4 bg-white/10 border border-white/10 text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-white/20 transition-all active:scale-95 group/btn">
                        Retrait Express
                        <svg class="w-4 h-4 ml-2 group-hover:-translate-y-0.5 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M5 10l7-7 7 7M5 19l7-7 7 7" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Transactions History --}}
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-3 lowercase">
                    <span class="w-1.5 h-6 bg-blue-600 rounded-full"></span>
                    <span class="first-letter:uppercase">Historique des Mouvements</span>
                </h3>
                <div class="flex gap-2">
                    <a href="{{ route('client.account.statement', ['account' => $account->id, 'format' => 'excel']) }}"
                        class="px-4 py-2 bg-emerald-50 text-emerald-600 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-emerald-100 transition-all flex items-center gap-2 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Excel
                    </a>
                    <a href="{{ route('client.account.statement', ['account' => $account->id, 'format' => 'pdf']) }}"
                        class="px-4 py-2 bg-rose-50 text-rose-600 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-rose-100 transition-all flex items-center gap-2 border border-rose-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        PDF
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Flux
                                </th>
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                    Description</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date &
                                    Heure</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">
                                    Statut</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                    Montant</th>
                                <th
                                    class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($transactions as $transaction)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div @class([
                                            'w-10 h-10 rounded-xl flex items-center justify-center text-sm shadow-sm',
                                            'bg-emerald-50 text-emerald-600' => $transaction->type === 'deposit',
                                            'bg-rose-50 text-rose-600' => $transaction->type === 'withdrawal',
                                            'bg-blue-50 text-blue-600' => !in_array($transaction->type, [
                                                'deposit',
                                                'withdrawal',
                                            ]),
                                        ])>
                                            @if ($transaction->type === 'deposit')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path d="M19 14l-7 7-7-7m14-8l-7 7-7-7" stroke-width="3"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path d="M5 10l7-7 7 7M5 19l7-7 7 7" stroke-width="3"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="space-y-0.5">
                                            <p class="text-sm font-bold text-gray-800 capitalize">
                                                {{ str_replace('_', ' ', $transaction->type) }}</p>
                                            <p class="text-xs font-medium text-gray-400 truncate max-w-[200px]">
                                                {{ $transaction->description ?? 'Transaction standard' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="space-y-0.5">
                                            <p class="text-sm font-bold text-gray-600">
                                                {{ $transaction->created_at->format('d M Y') }}</p>
                                            <p
                                                class="text-[10px] font-bold text-gray-300 uppercase tracking-widest underline decoration-gray-200">
                                                {{ $transaction->created_at->format('H:i') }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @php
                                            $stClass = match ($transaction->status) {
                                                'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                                'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                                'rejected' => 'bg-red-50 text-red-600 border-red-100',
                                                default => 'bg-gray-50 text-gray-500 border-gray-100',
                                            };
                                        @endphp
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border {{ $stClass }}">
                                            {{ $transaction->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span @class([
                                            'text-lg font-black tracking-tight',
                                            'text-emerald-600' => $transaction->type === 'deposit',
                                            'text-rose-600' => $transaction->type !== 'deposit',
                                        ])>
                                            {{ $transaction->type === 'deposit' ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', ' ') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gray-50 text-gray-400 hover:bg-blue-600 hover:text-white transition-all shadow-sm group">
                                                <svg class="w-4 h-4 group-hover:scale-110 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center space-y-4">
                                            <div class="p-4 bg-gray-50 rounded-full text-gray-200">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                            </div>
                                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Aucun
                                                mouvement enregistré</p>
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
    </div>
@endsection
