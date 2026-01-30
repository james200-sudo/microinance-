@extends('layouts.app')

@section('title', 'Mon Portail Premium - ' . config('app.name'))

@section('content')
    <div class="space-y-8">
        {{-- Header Section --}}
        <div class="bg-gray-900 rounded-xl overflow-hidden shadow-xl border border-gray-800 relative">
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
            <div class="px-8 py-12 flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
                <div class="space-y-4 text-center md:text-left">
                    <div
                        class="inline-flex items-center px-3 py-1 bg-blue-500/10 border border-blue-500/20 rounded-full text-blue-400 text-[10px] font-bold tracking-widest uppercase">
                        <span class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></span>
                        Compte Client Vérifié
                    </div>
                    <h1 class="text-4xl font-bold text-white tracking-tight">
                        Ravi de vous revoir, <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">{{ Auth::user()->name }}</span>
                    </h1>
                    <p class="text-gray-400 text-sm font-medium max-w-xl leading-relaxed">
                        Bienvenue sur votre espace de gestion financière sécurisé. Suivez vos comptes et effectuez vos
                        opérations en quelques clics.
                    </p>
                </div>

                <div class="flex items-center gap-6">
                    <div class="text-right hidden md:block">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Dernière activité</p>
                        <p class="text-white font-bold text-sm">{{ now()->format('d M Y, H:i') }}</p>
                    </div>
                    <div
                        class="h-12 w-12 bg-gray-800 rounded-xl border border-gray-700 flex items-center justify-center text-blue-400 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistics Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $totalBalance = $accounts->sum('balance');
                $stats = [
                    [
                        'label' => 'Solde Total',
                        'value' => number_format($totalBalance, 0, ',', ' ') . ' XAF',
                        'icon' =>
                            '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        'bg' => 'bg-blue-50',
                        'text' => 'text-blue-600',
                    ],
                    [
                        'label' => 'Comptes Ouverts',
                        'value' => $accounts->where('is_active', true)->count(),
                        'icon' =>
                            '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        'bg' => 'bg-emerald-50',
                        'text' => 'text-emerald-600',
                    ],
                    [
                        'label' => 'Crédits Actifs',
                        'value' => $credits->where('status', 'approved')->count(),
                        'icon' =>
                            '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        'bg' => 'bg-amber-50',
                        'text' => 'text-amber-600',
                    ],
                    [
                        'label' => 'Opérations (30j)',
                        'value' => $recentTransactions->count(),
                        'icon' =>
                            '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        'bg' => 'bg-indigo-50',
                        'text' => 'text-indigo-600',
                    ],
                ];
            @endphp

            @foreach ($stats as $stat)
                <div
                    class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 transition-all hover:shadow-blue-100 hover:border-blue-100 group">
                    <div class="flex items-start justify-between">
                        <div class="space-y-2">
                            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">{{ $stat['label'] }}
                            </p>
                            <p class="text-2xl font-bold text-gray-800 tracking-tight">{{ $stat['value'] }}</p>
                        </div>
                        <div
                            class="{{ $stat['bg'] }} {{ $stat['text'] }} p-3 rounded-xl transform group-hover:scale-110 group-hover:rotate-6 transition-all">
                            {!! $stat['icon'] !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Quick Actions --}}
        <div>
            <div class="flex items-center gap-3 mb-6">
                <span class="w-1.5 h-6 bg-blue-600 rounded-full"></span>
                <h2 class="text-xl font-bold text-gray-800 tracking-tight text-center">Services & Opérations</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $actions = [
                        [
                            'title' => 'Faire un Dépôt',
                            'route' => 'client.deposits',
                            'icon' =>
                                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                            'desc' => 'Alimenter un compte',
                            'bg' => 'bg-emerald-500',
                        ],
                        [
                            'title' => 'Faire un Retrait',
                            'route' => 'client.withdrawals',
                            'icon' =>
                                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                            'desc' => 'Retirer des espèces',
                            'bg' => 'bg-rose-500',
                        ],
                        [
                            'title' => 'Demander Crédit',
                            'route' => 'client.credits.create',
                            'icon' =>
                                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                            'desc' => 'Financer un projet',
                            'bg' => 'bg-blue-600',
                        ],
                        [
                            'title' => 'Historique',
                            'route' => 'client.history',
                            'icon' =>
                                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01m-.01 4h.01" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                            'desc' => 'Suivre vos flux',
                            'bg' => 'bg-gray-800',
                        ],
                    ];
                @endphp

                @foreach ($actions as $action)
                    <a href="{{ route($action['route']) }}"
                        class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm transition-all hover:shadow-lg hover:-translate-y-1 group">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-xl {{ $action['bg'] }} text-white flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform">
                                {!! $action['icon'] !!}
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">{{ $action['title'] }}
                                </h3>
                                <p class="text-xs text-gray-400 font-medium">{{ $action['desc'] }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Transactions Table --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between px-2">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-6 bg-emerald-500 rounded-full"></span>
                        <h2 class="text-xl font-bold text-gray-800 tracking-tight">Activités Récentes</h2>
                    </div>
                    <a href="{{ route('client.history') }}"
                        class="text-[10px] font-bold text-blue-600 uppercase tracking-widest hover:underline decoration-2 underline-offset-4 transition-all">
                        Voir tout le journal →
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50/50 border-b border-gray-100">
                                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Type
                                    </th>
                                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                        Référence</th>
                                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date
                                    </th>
                                    <th
                                        class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                        Montant</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recentTransactions as $transaction)
                                    <tr class="hover:bg-gray-50/80 transition-all group">
                                        <td class="px-8 py-4">
                                            <div class="flex items-center gap-3">
                                                <div @class([
                                                    'w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all group-hover:scale-110',
                                                    'bg-emerald-50 text-emerald-600 border border-emerald-100' =>
                                                        $transaction->type === 'deposit',
                                                    'bg-rose-50 text-rose-600 border border-rose-100' =>
                                                        $transaction->type === 'withdrawal',
                                                    'bg-blue-50 text-blue-600 border border-blue-100' => !in_array(
                                                        $transaction->type,
                                                        ['deposit', 'withdrawal']),
                                                ])>
                                                    @if ($transaction->type === 'deposit')
                                                        ↓
                                                    @else
                                                        ↑
                                                    @endif
                                                </div>
                                                <span class="text-xs font-bold text-gray-700 capitalize">
                                                    {{ $transaction->type === 'deposit' ? 'Crédit' : ($transaction->type === 'withdrawal' ? 'Débit' : $transaction->type) }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <span
                                                class="text-[10px] font-bold text-gray-400 font-mono group-hover:text-blue-600 transition-colors">{{ $transaction->reference_number }}</span>
                                        </td>
                                        <td class="px-8 py-4">
                                            <span
                                                class="text-xs font-bold text-gray-500">{{ $transaction->created_at->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="px-8 py-4 text-right">
                                            <span @class([
                                                'text-sm font-black tracking-tight',
                                                'text-emerald-600' => $transaction->type === 'deposit',
                                                'text-rose-600' => $transaction->type !== 'deposit',
                                            ])>
                                                {{ $transaction->type === 'deposit' ? '+' : '-' }}
                                                {{ number_format($transaction->amount, 0, ',', ' ') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-16 text-center">
                                            <p class="text-xs font-bold text-gray-300 uppercase tracking-widest italic">
                                                Aucune opération trouvée</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Accounts Sidebar --}}
            <div class="space-y-6">
                <div class="flex items-center gap-2 mb-2 px-2">
                    <span class="w-1.5 h-6 bg-gray-900 rounded-full"></span>
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight">Mes Comptes</h2>
                </div>

                <div class="space-y-5">
                    @forelse($accounts as $account)
                        <div
                            class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 transition-all hover:border-blue-400 hover:shadow-blue-50 group">
                            <div class="space-y-5">
                                <div class="flex justify-between items-start">
                                    <div class="space-y-1">
                                        <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                            {{ $account->account_type }}</h3>
                                        <p
                                            class="text-xs font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                                            {{ $account->numero_compte }}</p>
                                    </div>
                                    <span @class([
                                        'px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-widest border',
                                        'bg-emerald-50 text-emerald-600 border-emerald-100' => $account->is_active,
                                        'bg-rose-50 text-rose-600 border-rose-100' => !$account->is_active,
                                    ])>
                                        {{ $account->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                                <div
                                    class="bg-gray-50 rounded-lg p-4 group-hover:bg-blue-50 transition-colors shadow-inner">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Solde
                                        Disponible</p>
                                    <p class="text-2xl font-black text-gray-900 tracking-tighter">
                                        {{ number_format($account->balance, 0, ',', ' ') }}
                                        <span class="text-xs text-gray-400 ml-1 font-bold">XAF</span>
                                    </p>
                                </div>
                                <a href="{{ route('client.account.show', $account) }}"
                                    class="block w-full text-center py-3 bg-white border border-gray-200 text-gray-500 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all shadow-sm">
                                    Consulter le détail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl p-10 text-center">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest italic">Aucun compte ouvert
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
