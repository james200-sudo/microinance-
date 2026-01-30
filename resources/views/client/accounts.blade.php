@extends('layouts.app')

@section('title', 'Mes Comptes Portefeuilles')

@section('content')
    <div class="space-y-8">
        {{-- Page Header --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Portefeuille</span>
                        <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ count($accounts) }}
                            Comptes Actifs</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Mes Comptes</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1 uppercase tracking-widest">Gestion centralisée de vos
                        avoirs</p>
                </div>

                <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Solde Total Cumulé</p>
                        <p class="text-2xl font-black text-blue-600 tracking-tighter">
                            {{ number_format($accounts->sum('balance'), 0, ',', ' ') }} <span
                                class="text-xs font-bold text-gray-400">XAF</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Accounts Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($accounts as $account)
                <div
                    class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden flex flex-col hover:shadow-xl transition-all duration-300">
                    {{-- Card Header --}}
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <div class="space-y-0.5">
                            <span @class([
                                'px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-widest border',
                                'bg-blue-50 text-blue-600 border-blue-100' =>
                                    $account->account_type == 'epargne',
                                'bg-gray-50 text-gray-600 border-gray-200' =>
                                    $account->account_type != 'epargne',
                            ])>
                                {{ $account->account_type }}
                            </span>
                            <h3 class="text-xs font-bold text-gray-400 font-mono tracking-tighter block">
                                {{ $account->numero_compte }}</h3>
                        </div>
                        <div @class([
                            'h-10 w-10 rounded-lg flex items-center justify-center shadow-sm',
                            'bg-blue-600 text-white' => $account->account_type == 'epargne',
                            'bg-gray-800 text-white' => $account->account_type != 'epargne',
                        ])>
                            @if ($account->account_type == 'epargne')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            @endif
                        </div>
                    </div>

                    {{-- Balance --}}
                    <div class="p-6 flex-grow bg-white">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Solde
                            Disponible</label>
                        <div class="flex items-baseline gap-2">
                            <p class="text-3xl font-black text-gray-800 tracking-tighter">
                                {{ number_format($account->balance, 0, ',', ' ') }}</p>
                            <span class="text-xs font-bold text-gray-400">XAF</span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="p-6 pt-0 space-y-3">
                        <a href="{{ route('client.account.show', $account) }}"
                            class="w-full flex items-center justify-center gap-2 py-3 bg-gray-900 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-black transition-all shadow-md">
                            Historique Complet
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('client.deposits', ['account_id' => $account->id]) }}"
                                class="py-2.5 text-center bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-blue-100 transition-colors border border-blue-100">
                                Dépôt
                            </a>
                            <a href="{{ route('client.withdrawals', ['account_id' => $account->id]) }}"
                                class="py-2.5 text-center bg-rose-50 text-rose-600 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-rose-100 transition-colors border border-rose-100">
                                Retrait
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl text-center">
                    <div class="max-w-xs mx-auto space-y-4">
                        <div
                            class="h-16 w-16 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center mx-auto text-gray-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-800 tracking-tight">Aucun compte ouvert</h3>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Prenez contact pour ouvrir un
                            compte</p>
                        <a href="mailto:contact@apa-eze.cm"
                            class="inline-block px-8 py-3 bg-blue-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg">
                            Nous Contacter
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
