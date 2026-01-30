@extends('layouts.app')

@section('title', 'Rapport Crédits')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Rapport Crédits
            </h2>
            <p class="text-gray-600 mt-1">Analyse du portefeuille de crédits</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('reports.credits.export-pdf') }}"
                class="inline-flex items-center px-4 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700 active:bg-rose-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 transition ease-in-out duration-150 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Télécharger PDF
            </a>
            <a href="{{ route('reports.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                ← Retour
            </a>
        </div>
    </div>
@endsection

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500 p-6">
            <div class="text-gray-500 text-sm font-medium">Demandes en Attente</div>
            <div class="mt-2 flex items-baseline">
                <div class="text-3xl font-bold text-gray-900">{{ $summary['total_demandes'] }}</div>
                <div class="ml-2 text-sm text-gray-500">dossiers</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500 p-6">
            <div class="text-gray-500 text-sm font-medium">Crédits Actifs</div>
            <div class="mt-2 flex items-baseline">
                <div class="text-3xl font-bold text-gray-900">{{ $summary['total_actifs'] }}</div>
                <div class="ml-2 text-sm text-gray-500">dossiers</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500 p-6">
            <div class="text-gray-500 text-sm font-medium">Montant Total Approuvé</div>
            <div class="mt-2 flex items-baseline">
                <div class="text-2xl font-bold text-gray-900">
                    {{ number_format($summary['montant_total_approuve'], 0, ',', ' ') }}</div>
                <div class="ml-2 text-sm text-gray-500">XAF</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500 p-6">
            <div class="text-gray-500 text-sm font-medium">Taux de Remboursement</div>
            <div class="mt-2 flex items-baseline">
                <div class="text-3xl font-bold text-gray-900">
                    @php
                        $rate =
                            $summary['montant_total_approuve'] > 0
                                ? ($summary['montant_total_rembourse'] / $summary['montant_total_approuve']) * 100
                                : 0;
                    @endphp
                    {{ number_format($rate, 1) }}%
                </div>
            </div>
        </div>
    </div>

    <!-- Credits List -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Liste des Crédits</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Crédit
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Progression</th>
                        <th scope="col"
                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($credits as $credit)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $credit->credit_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $credit->client->full_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ number_format($credit->amount, 0, ',', ' ') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $credit->duration_months }} mois
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'active' => 'bg-green-100 text-green-800',
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-purple-100 text-purple-800',
                                        'defaulted' => 'bg-red-100 text-red-800',
                                        'rejected' => 'bg-gray-100 text-gray-800',
                                    ];
                                    $class = $statusClasses[$credit->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }}">
                                    {{ ucfirst($credit->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap align-middle">
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full"
                                        style="width: {{ $credit->total_to_repay > 0 ? min(100, ($credit->amount_paid / $credit->total_to_repay) * 100) : 0 }}%">
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1 inline-block">
                                    {{ $credit->total_to_repay > 0 ? round(($credit->amount_paid / $credit->total_to_repay) * 100) : 0 }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('credits.show', $credit) }}"
                                    class="text-indigo-600 hover:text-indigo-900">Voir details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                Aucune donnée de crédit disponible
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($credits->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $credits->links() }}
            </div>
        @endif
    </div>
@endsection
