@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-bold text-3xl text-gray-900">
                🏦 Tableau de Bord
            </h2>
            <p class="text-gray-600 mt-1">Bienvenue dans votre interface de gestion de microfinance</p>
        </div>
        <div class="text-sm text-gray-500">
            {{ now()->format('d F Y') }}
        </div>
    </div>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            <!-- KPIs Principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Clients -->
                <div
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-blue-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Clients</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['totalClients'] ?? 0 }}</p>
                            <p class="text-xs text-green-600 mt-2">↑ 12% ce mois</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM15 20H9m6 0H9">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Comptes -->
                <div
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-purple-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Comptes Actifs</p>
                            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $stats['totalComptes'] ?? 0 }}</p>
                            <p class="text-xs text-green-600 mt-2">↑ 8% ce mois</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Épargne Totale -->
                <div
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-green-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Épargne Totale</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">
                                {{ number_format($stats['soldeTotal'] ?? 0, 0, ',', ' ') }} XAF</p>
                            <p class="text-xs text-green-600 mt-2">↑ 5.2% cette semaine</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Crédits en Cours -->
                <div
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-orange-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Crédits Actifs</p>
                            <p class="text-3xl font-bold text-orange-600 mt-2">
                                {{ number_format($stats['creditEnCours'] ?? 0, 0, ',', ' ') }} XAF</p>
                            <p class="text-xs text-green-600 mt-2">↑ 3% ce mois</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques et Données -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Graphique Transactions -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900">📊 Évolution des Transactions</h3>
                        <select class="text-sm px-3 py-1 border border-gray-300 rounded-lg text-gray-700">
                            <option>30 jours</option>
                            <option>3 mois</option>
                            <option>6 mois</option>
                        </select>
                    </div>

                    <div class="relative" style="height: 300px;">
                        <canvas id="transactionsChart"></canvas>
                    </div>
                </div>

                <!-- Graphique Crédits par Statut -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">💰 Distribution Crédits</h3>

                    <div class="relative" style="height: 300px;">
                        <canvas id="creditsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Graphiques Supplémentaires -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Graphique Soldes des Comptes -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">💳 Répartition des Soldes</h3>

                    <div class="relative" style="height: 250px;">
                        <canvas id="accountsBalanceChart"></canvas>
                    </div>
                </div>

                <!-- Graphique Croissance -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">📈 Croissance Mensuelle</h3>

                    <div class="relative" style="height: 250px;">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Actions Rapides -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">⚡ Actions Rapides</h3>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <a href="{{ route('transactions.create') }}"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 transition transform hover:scale-105">
                        <div class="bg-blue-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Nouveau Dépôt</span>
                    </a>

                    <a href="{{ route('transactions.create') }}"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-red-50 to-red-100 hover:from-red-100 hover:to-red-200 transition transform hover:scale-105">
                        <div class="bg-red-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Retrait</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 transition transform hover:scale-105">
                        <div class="bg-purple-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16V4m0 0L3 8m4-4l4 4l8-8v8m0 0l4-4m-4 4v8"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Transfert</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 transition transform hover:scale-105">
                        <div class="bg-green-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Crédit</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-indigo-50 to-indigo-100 hover:from-indigo-100 hover:to-indigo-200 transition transform hover:scale-105">
                        <div class="bg-indigo-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Remboursement</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center p-4 rounded-lg bg-gradient-to-br from-cyan-50 to-cyan-100 hover:from-cyan-100 hover:to-cyan-200 transition transform hover:scale-105">
                        <div class="bg-cyan-500 p-3 rounded-full mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-800 text-center">Rapports</span>
                    </a>
                </div>
            </div>

            <!-- Clients avec Solde Élevé -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">👥 Top Clients</h3>

                    <div class="space-y-3">
                        @forelse($topClients ?? [] as $index => $clientAccount)
                            @php
                                $client = $clientAccount->client;
                                $initials = strtoupper(
                                    substr($client->first_name ?? 'U', 0, 1) . substr($client->last_name ?? '', 0, 1),
                                );
                            @endphp
                            <div
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-300 flex items-center justify-center">
                                        <span class="font-bold text-slate-700">{{ $initials }}</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $client->first_name }}
                                            {{ $client->last_name }}</p>
                                        <p class="text-sm text-gray-600">{{ ucfirst($client->activity_type) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">
                                        {{ number_format($clientAccount->total_balance, 0, ',', ' ') }} XAF</p>
                                    <p class="text-xs text-green-600">{{ $client->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <p>Aucun client avec solde</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">📈 Performance du Mois</h3>

                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Dépôts</span>
                                <span class="text-sm font-bold text-gray-900">{{ $performance['deposits'] ?? 50 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $performance['deposits'] ?? 50 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Retraits</span>
                                <span
                                    class="text-sm font-bold text-gray-900">{{ $performance['withdrawals'] ?? 40 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $performance['withdrawals'] ?? 40 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Crédits Octroyés</span>
                                <span
                                    class="text-sm font-bold text-gray-900">{{ $performance['creditsGranted'] ?? 65 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-orange-400 to-orange-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $performance['creditsGranted'] ?? 65 }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Remboursements</span>
                                <span
                                    class="text-sm font-bold text-gray-900">{{ $performance['creditsRepaid'] ?? 85 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-purple-400 to-purple-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $performance['creditsRepaid'] ?? 85 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-slate-50 rounded-lg border border-slate-200">
                        <p class="text-sm text-slate-900 font-semibold">💡 Insight</p>
                        <p class="text-sm text-slate-800 mt-1">
                            @if (($performance['creditsRepaid'] ?? 0) >= 80)
                                Le taux de remboursement de {{ $performance['creditsRepaid'] ?? 0 }}% dépasse votre
                                objectif mensuel. Excellent travail!
                            @else
                                Continuez vos efforts pour améliorer le taux de remboursement ce mois-ci.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        // Palettes de couleurs douces et professionnelles
        const softColors = {
            primary: '#4B7BA7',
            success: '#5B8C5A',
            warning: '#C8A86E',
            danger: '#A85C5C',
            info: '#5B88A0',
            purple: '#7B68A8'
        };

        // Graphique des Transactions
        const transactionsCtx = document.getElementById('transactionsChart')?.getContext('2d');
        if (transactionsCtx) {
            new Chart(transactionsCtx, {
                type: 'line',
                data: {
                    labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4', 'Sem 5', 'Sem 6'],
                    datasets: [{
                            label: 'Dépôts',
                            data: [12000, 19000, 15500, 21000, 24500, 28000],
                            borderColor: softColors.success,
                            backgroundColor: 'rgba(91, 140, 90, 0.08)',
                            tension: 0.4,
                            borderWidth: 2,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: softColors.success,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                        },
                        {
                            label: 'Retraits',
                            data: [8000, 12000, 11000, 13500, 16000, 18500],
                            borderColor: softColors.danger,
                            backgroundColor: 'rgba(168, 92, 92, 0.08)',
                            tension: 0.4,
                            borderWidth: 2,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: softColors.danger,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#6B7280',
                                padding: 20,
                                usePointStyle: true,
                            }
                        },
                        filler: {
                            propagate: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F3F4F6',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#9CA3AF',
                                font: {
                                    size: 11
                                }
                            },
                            title: {
                                display: true,
                                text: 'Montant (XAF)',
                                color: '#6B7280'
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#9CA3AF',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }

        // Graphique Distribution Crédits (Donut)
        const creditsCtx = document.getElementById('creditsChart')?.getContext('2d');
        if (creditsCtx) {
            new Chart(creditsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Approuvés', 'En Attente', 'Remboursés', 'Rejetés'],
                    datasets: [{
                        data: [45, 20, 28, 7],
                        backgroundColor: [
                            softColors.success,
                            softColors.warning,
                            softColors.primary,
                            softColors.danger
                        ],
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#6B7280',
                                padding: 20,
                                usePointStyle: true,
                            }
                        }
                    }
                }
            });
        }

        // Graphique Répartition Soldes (Bar)
        const accountsCtx = document.getElementById('accountsBalanceChart')?.getContext('2d');
        if (accountsCtx) {
            new Chart(accountsCtx, {
                type: 'bar',
                data: {
                    labels: ['0-100K', '100K-500K', '500K-1M', '1M-5M', '+5M'],
                    datasets: [{
                        label: 'Nombre de Comptes',
                        data: [45, 52, 38, 28, 12],
                        backgroundColor: [
                            'rgba(75, 123, 167, 0.6)',
                            'rgba(75, 123, 167, 0.5)',
                            'rgba(75, 123, 167, 0.4)',
                            'rgba(75, 123, 167, 0.3)',
                            'rgba(75, 123, 167, 0.2)'
                        ],
                        borderColor: softColors.primary,
                        borderWidth: 1.5,
                        borderRadius: 4,
                        barPercentage: 0.7,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: '#F3F4F6',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#9CA3AF',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6B7280',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }

        // Graphique Croissance Mensuelle (Radar)
        const growthCtx = document.getElementById('growthChart')?.getContext('2d');
        if (growthCtx) {
            new Chart(growthCtx, {
                type: 'radar',
                data: {
                    labels: ['Clients', 'Comptes', 'Crédits', 'Transactions', 'Remboursements'],
                    datasets: [{
                        label: 'Croissance (%)',
                        data: [12, 8, 15, 18, 22],
                        borderColor: softColors.primary,
                        backgroundColor: 'rgba(75, 123, 167, 0.12)',
                        pointBackgroundColor: softColors.primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.3,
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                color: '#6B7280',
                                padding: 20,
                            }
                        }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 25,
                            grid: {
                                color: '#E5E7EB'
                            },
                            ticks: {
                                color: '#9CA3AF',
                                font: {
                                    size: 10
                                },
                                stepSize: 5
                            },
                            pointLabels: {
                                color: '#6B7280',
                                font: {
                                    size: 12,
                                    weight: '500'
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
