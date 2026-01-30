@extends('layouts.app')

@section('title', 'Mon Portail Client - Microfinance')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
        <div class="space-y-8 animate-in fade-in duration-500">
            {{-- Enhanced Profile Header --}}
            <div class="relative bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="h-32 bg-gradient-to-r from-blue-600 via-indigo-700 to-purple-800"></div>
                <div class="px-8 pb-8">
                    <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                        <div class="relative group">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur-md opacity-40">
                            </div>
                            <div class="relative h-32 w-32 rounded-2xl bg-white p-2 shadow-xl">
                                <div
                                    class="h-full w-full rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-4xl font-extrabold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 text-center md:text-left pt-4">
                            <h1 class="text-3xl font-black text-gray-900 leading-tight">Mon Portail Personnel</h1>
                            <p
                                class="text-gray-500 font-bold mt-1 uppercase tracking-widest text-xs flex items-center justify-center md:justify-start gap-2">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                Bienvenue, <span class="text-blue-600">{{ Auth::user()->name }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                @php
                    $actions = [
                        [
                            'route' => 'client.accounts',
                            'icon' => '💼',
                            'title' => 'Comptes',
                            'desc' => 'Gérer mes soldes',
                            'color' => 'from-blue-500 to-indigo-600',
                        ],
                        [
                            'route' => 'client.deposits',
                            'icon' => '📤',
                            'title' => 'Dépôts',
                            'desc' => 'Ajouter des fonds',
                            'color' => 'from-emerald-500 to-teal-600',
                        ],
                        [
                            'route' => 'client.withdrawals',
                            'icon' => '📥',
                            'title' => 'Retraits',
                            'desc' => 'Retirer de l\'argent',
                            'color' => 'from-orange-500 to-amber-600',
                        ],
                        [
                            'route' => 'client.credits',
                            'icon' => '💰',
                            'title' => 'Crédits',
                            'desc' => 'Mes emprunts',
                            'color' => 'from-purple-500 to-violet-600',
                        ],
                    ];
                @endphp

                @foreach ($actions as $action)
                    <a href="{{ route($action['route']) }}"
                        class="group relative overflow-hidden bg-white/80 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl hover:scale-[1.02] transition-all transform active:scale-95">
                        <div
                            class="absolute -right-4 -top-4 opacity-5 transform group-hover:scale-125 transition-transform duration-500">
                            <span class="text-8xl">{{ $action['icon'] }}</span>
                        </div>
                        <div class="relative z-10 space-y-3">
                            <div
                                class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $action['color'] }} flex items-center justify-center text-2xl shadow-lg group-hover:shadow-{{ explode('-', $action['color'])[1] }}-200 transition-all">
                                {{ $action['icon'] }}
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-gray-900">{{ $action['title'] }}</h3>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-tighter">{{ $action['desc'] }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- High-Value Accounts Summary --}}
                <div class="space-y-6">
                    <div class="flex items-center justify-between px-2">
                        <h2 class="text-2xl font-black text-gray-900 border-l-4 border-blue-600 pl-4">Mes Comptes</h2>
                        <a href="{{ route('client.accounts') }}"
                            class="text-xs font-extrabold text-blue-600 uppercase tracking-widest hover:underline">Tout voir
                            →</a>
                    </div>

                    <div class="space-y-4">
                        @forelse($accounts as $account)
                            <div
                                class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-gray-50 hover:border-blue-200 transition-all group">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $account->account_type }}</h3>
                                            <p class="text-[10px] font-black text-gray-400 tracking-widest uppercase">N°
                                                {{ $account->account_number }}</p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-black rounded-lg border border-green-200 uppercase">
                                        {{ $account->status }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-end">
                                    <div class="space-y-1">
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Solde
                                            Disponible</p>
                                        <p class="text-2xl font-black text-gray-900">
                                            {{ number_format($account->solde, 0, ',', ' ') }} <span
                                                class="text-sm font-bold text-gray-400">{{ $account->currency }}</span>
                                        </p>
                                    </div>
                                    <a href="{{ route('client.account.show', $account) }}"
                                        class="p-2 bg-gray-50 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-all transform group-hover:translate-x-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50 rounded-3xl p-12 text-center border-2 border-dashed border-gray-200">
                                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Aucun compte actif</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Enhanced Recent Transactions --}}
                <div class="space-y-6">
                    <div class="flex items-center justify-between px-2">
                        <h2 class="text-2xl font-black text-gray-900 border-l-4 border-emerald-500 pl-4">Activités Récentes
                        </h2>
                        <span
                            class="px-3 py-1 bg-white shadow-sm rounded-full text-[10px] font-black text-gray-500 uppercase tracking-widest">Temps
                            réel</span>
                    </div>

                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="divide-y divide-gray-50">
                            @forelse($recentTransactions as $transaction)
                                <div class="p-5 hover:bg-gray-50 transition-colors group">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div @class([
                                                'w-12 h-12 rounded-2xl flex items-center justify-center transition-transform group-hover:rotate-12',
                                                'bg-emerald-100 text-emerald-600' => $transaction->type === 'deposit',
                                                'bg-rose-100 text-rose-600' => $transaction->type === 'withdrawal',
                                                'bg-indigo-100 text-indigo-600' => !in_array($transaction->type, [
                                                    'deposit',
                                                    'withdrawal',
                                                ]),
                                            ])>
                                                @if ($transaction->type === 'deposit')
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path d="M19 14l-7 7-7-7m14-8l-7 7-7-7"></path>
                                                    </svg>
                                                @elseif($transaction->type === 'withdrawal')
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path d="M5 10l7-7 7 7M5 20l7-7 7 7"></path>
                                                    </svg>
                                                @else
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-gray-900 leading-none mb-1">
                                                    {{ ucfirst($transaction->type) }}</p>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-tight">
                                                    {{ $transaction->created_at->format('d M, H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p @class([
                                                'text-lg font-black tracking-tight',
                                                'text-emerald-600' => $transaction->type === 'deposit',
                                                'text-rose-600' => !($transaction->type === 'deposit'),
                                            ])>
                                                {{ $transaction->type === 'deposit' ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', ' ') }}
                                            </p>
                                            <div class="flex items-center justify-end gap-1 mt-1">
                                                <span @class([
                                                    'w-1.5 h-1.5 rounded-full',
                                                    'bg-emerald-500' => $transaction->status === 'completed',
                                                    'bg-amber-500 animate-pulse' => $transaction->status === 'pending',
                                                    'bg-rose-500' => $transaction->status === 'failed',
                                                ])></span>
                                                <span
                                                    class="text-[9px] font-black uppercase text-gray-400 tracking-widest">{{ $transaction->status }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-12 text-center">
                                    <p class="text-xs font-bold text-gray-400 uppercase">Aucune transaction récente</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Call to Action Card --}}
            <div
                class="relative bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 rounded-3xl p-8 lg:p-12 shadow-2xl overflow-hidden group">
                <div
                    class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 rounded-full blur-[100px] group-hover:scale-150 transition-transform duration-1000">
                </div>
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 items-center gap-8">
                    <div class="space-y-4">
                        <h3 class="text-3xl font-black text-white leading-tight">Optimisez vos finances avec nos offres de
                            crédit</h3>
                        <p class="text-blue-100/80 font-medium">Découvrez des taux préférentiels adaptés à vos projets
                            personnels et professionnels.</p>
                        <div class="flex gap-4 pt-4">
                            <a href="{{ route('client.credits') }}"
                                class="px-8 py-4 bg-white text-blue-600 font-black rounded-xl hover:shadow-2xl hover:scale-105 transition-all transform active:scale-95 uppercase text-xs tracking-widest">
                                En savoir plus
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:flex justify-end">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 text-center">
                                <p class="text-2xl font-black text-white">48h</p>
                                <p class="text-[10px] font-bold text-blue-200 uppercase tracking-tighter">Réponse rapide</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 text-center">
                                <p class="text-2xl font-black text-white">0%</p>
                                <p class="text-[10px] font-bold text-blue-200 uppercase tracking-tighter">Frais de dossier
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
