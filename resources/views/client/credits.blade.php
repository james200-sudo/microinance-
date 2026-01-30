@extends('layouts.app')

@section('title', 'Gestion de mes Crédits')

@section('content')
    <div class="space-y-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Financement</span>
                        <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Suivi de
                            Portefeuille</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Mes Crédits</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1 uppercase tracking-widest">Historique et suivi de vos
                        demandes</p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('client.credits.export') }}"
                        class="px-5 py-2.5 bg-emerald-50 border border-emerald-100 text-emerald-600 font-bold rounded-lg hover:bg-emerald-100 transition-all text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Exporter PDF
                    </a>
                    <a href="{{ route('client.credits.create') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-blue-600 text-white text-sm font-bold uppercase tracking-widest rounded-lg hover:bg-blue-700 transition-all shadow-lg active:scale-95">
                        Nouvelle Demande
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="creditsTable" class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Référence
                            </th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Compte</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                Montant</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">
                                Durée</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">
                                Taux</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">
                                Statut</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($credits as $credit)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm font-bold text-gray-800">#{{ $credit->credit_number ?? 'CR-' . str_pad($credit->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-400 font-mono">
                                    {{ $credit->account?->numero_compte ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-gray-800 text-right">
                                    {{ number_format($credit->amount, 0, ',', ' ') }} <span
                                        class="text-[10px] text-gray-400 font-bold uppercase">XAF</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800 text-center">
                                    {{ $credit->duration_months }} <span
                                        class="text-[10px] text-gray-400 font-bold uppercase">Mois</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800 text-center">
                                    {{ $credit->interest_rate ?? '-' }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $statusClass = match ($credit->status) {
                                            'approved', 'active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            default => 'bg-red-50 text-red-600 border-red-100',
                                        };
                                    @endphp
                                    <span
                                        class="px-3 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase border {{ $statusClass }}">
                                        {{ $credit->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('credits.show', $credit) }}"
                                            class="px-3 py-1.5 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-lg text-xs font-bold transition-all">
                                            Détails
                                        </a>
                                        @can('repay', $credit)
                                            <a href="{{ route('credits.show', $credit) }}#repay"
                                                class="px-3 py-1.5 bg-blue-600 text-white hover:bg-blue-700 rounded-lg text-xs font-bold transition-all shadow-sm">
                                                Rembourser
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="p-4 bg-gray-50 rounded-full text-gray-200">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Aucun crédit
                                            actif</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Simple client-side sorting/pagination could be added here.
            // For now we keep server pagination; enhance with DataTables if needed.
        });
    </script>
@endsection
