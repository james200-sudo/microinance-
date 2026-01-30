@extends('layouts.app')

@section('title', 'Centre de Rapports')

@section('header')
    <h2 class="font-bold text-2xl text-gray-800 leading-tight">
        Centre de Rapports
    </h2>
    <p class="text-gray-600 mt-1">Tableau de bord analytique</p>
@endsection

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border-b-4 border-indigo-600">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Clients Total</h3>
            <div class="mt-2 flex items-center justify-between">
                <span class="text-3xl font-bold text-gray-900">{{ $stats['totalClients'] }}</span>
                <span class="text-sm text-green-600 bg-green-100 px-2 py-1 rounded-full">{{ $stats['clientsActifs'] }}
                    Actifs</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-b-4 border-blue-600">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Solde Total Dépôts</h3>
            <div class="mt-2">
                <span class="text-2xl font-bold text-gray-900">{{ number_format($stats['soldeTotal'], 0, ',', ' ') }}</span>
                <span class="text-sm text-gray-500">XAF</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-b-4 border-green-600">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Crédits Actifs</h3>
            <div class="mt-2">
                <span
                    class="text-2xl font-bold text-gray-900">{{ number_format($stats['montantCredit']['actif'], 0, ',', ' ') }}</span>
                <span class="text-sm text-gray-500">XAF</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-b-4 border-purple-600">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Crédits Remboursés</h3>
            <div class="mt-2">
                <span
                    class="text-2xl font-bold text-gray-900">{{ number_format($stats['montantCredit']['rembourse'], 0, ',', ' ') }}</span>
                <span class="text-sm text-gray-500">XAF</span>
            </div>
        </div>
    </div>

    <!-- Quick Access Links -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('reports.clients') }}"
            class="group block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Rapport Clients</h3>
            <p class="text-sm text-gray-500 mt-1">Liste détaillée et segments</p>
        </a>

        <a href="{{ route('reports.transactions') }}"
            class="group block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-green-50 rounded-lg text-green-600 group-hover:bg-green-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-green-500 transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Rapport Transactions</h3>
            <p class="text-sm text-gray-500 mt-1">Flux financiers et historique</p>
        </a>

        <a href="{{ route('reports.credits') }}"
            class="group block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-purple-50 rounded-lg text-purple-600 group-hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-500 transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Rapport Crédits</h3>
            <p class="text-sm text-gray-500 mt-1">Performance du crédit</p>
        </a>

        <a href="{{ route('reports.portefeuille') }}"
            class="group block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-red-50 rounded-lg text-red-600 group-hover:bg-red-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Portefeuille</h3>
            <p class="text-sm text-gray-500 mt-1">Analyse des actifs</p>
        </a>
    </div>

    <!-- Chart.js Monthly Transaction Chart -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
        <div class="flex justify-between items-end mb-6">
            <h3 class="text-lg font-bold text-gray-800">Transactions par Mois <span
                    class="text-sm font-normal text-gray-500 ml-2">(6 derniers mois)</span></h3>
        </div>

        <div class="relative h-80 w-full">
            <canvas id="transactionsChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('transactionsChart').getContext('2d');

            // Données depuis Laravel
            const chartData = @json($stats['transactionsParMois']);
            const labels = Object.keys(chartData);
            const data = Object.values(chartData);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Montant (XAF)',
                        data: data,
                        backgroundColor: 'rgba(79, 70, 229, 0.8)', // Indigo
                        borderColor: 'rgba(79, 70, 229, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        hoverBackgroundColor: 'rgba(99, 102, 241, 0.9)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            padding: 12,
                            borderColor: 'rgba(79, 70, 229, 0.5)',
                            borderWidth: 1,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return new Intl.NumberFormat('fr-FR').format(context.parsed.y) +
                                        ' XAF';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('fr-FR', {
                                        notation: 'compact',
                                        compactDisplay: 'short'
                                    }).format(value);
                                },
                                color: '#6B7280',
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                color: 'rgba(229, 231, 235, 0.5)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#6B7280',
                                font: {
                                    size: 12,
                                    weight: '600'
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });
        });
    </script>
@endpush
