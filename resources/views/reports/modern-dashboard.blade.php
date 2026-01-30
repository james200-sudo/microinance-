<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-3xl text-gray-900">
                    📊 Rapports et Statistiques
                </h2>
                <p class="text-gray-600 mt-1">Analyse complète de votre activité de microfinance</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 to-indigo-50 min-h-screen">
        <div class="max-w-7xl mx-auto">

            <!-- Filtres -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">🔍 Filtrer les données</h3>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                        <select name="period" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="today">Aujourd'hui</option>
                            <option value="week">Cette semaine</option>
                            <option value="month" selected>Ce mois</option>
                            <option value="quarter">Ce trimestre</option>
                            <option value="year">Cette année</option>
                            <option value="custom">Personnalisé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type d'opération</label>
                        <select name="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Tous</option>
                            <option value="depot">Dépôts</option>
                            <option value="retrait">Retraits</option>
                            <option value="transfert">Transferts</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Branche/Agence</label>
                        <select name="branch" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Toutes</option>
                            <option value="siège">Siège</option>
                            <option value="antenne1">Antenne 1</option>
                            <option value="antenne2">Antenne 2</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            Filtrer
                        </button>
                        <a href="#" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition border border-gray-300">
                            ↻
                        </a>
                    </div>
                </form>
            </div>

            <!-- KPIs Rapports -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-600 text-sm font-medium">Total Dépôts</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format($stats['totalClients'] * 50000, 0, ',', ' ') }} XAF</p>
                    <p class="text-xs text-green-600 mt-2">↑ 8.5% par rapport au mois dernier</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-600 text-sm font-medium">Total Retraits</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ number_format($stats['soldeTotal'] / 2, 0, ',', ' ') }} XAF</p>
                    <p class="text-xs text-green-600 mt-2">↓ 3.2% par rapport au mois dernier</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                    <p class="text-gray-600 text-sm font-medium">Solde Net</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ number_format($stats['soldeTotal'] / 2, 0, ',', ' ') }} XAF</p>
                    <p class="text-xs text-green-600 mt-2">↑ 2.1% par rapport au mois dernier</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                    <p class="text-gray-600 text-sm font-medium">Nombre Transactions</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">1,247</p>
                    <p class="text-xs text-green-600 mt-2">↑ 15.3% par rapport au mois dernier</p>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Graphique Activités -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">📈 Activités du Mois</h3>
                    <div class="h-64 bg-gradient-to-br from-blue-50 to-purple-50 rounded-lg flex items-center justify-center">
                        <p class="text-gray-500 text-center">
                            <svg class="w-16 h-16 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Graphique en cours de chargement...
                        </p>
                    </div>
                </div>

                <!-- Distribution par Type -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">🥧 Distribution par Type</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Dépôts</span>
                                <span class="text-sm font-bold text-gray-900">42%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-green-500 h-3 rounded-full" style="width: 42%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Retraits</span>
                                <span class="text-sm font-bold text-gray-900">35%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-red-500 h-3 rounded-full" style="width: 35%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Transferts</span>
                                <span class="text-sm font-bold text-gray-900">18%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-500 h-3 rounded-full" style="width: 18%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">Autres</span>
                                <span class="text-sm font-bold text-gray-900">5%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-purple-500 h-3 rounded-full" style="width: 5%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau Transactions -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">📋 Transactions Détaillées</h3>
                    <div class="space-x-2">
                        <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                            📥 Importer
                        </button>
                        <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                            📊 Export Excel
                        </button>
                        <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                            📄 Export PDF
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Client</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Type</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Montant</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Agent</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 10; $i++)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ now()->subDays(random_int(1,30))->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">Client {{ $i }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @switch(random_int(1,3))
                                            @case(1)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Dépôt</span>
                                                @break
                                            @case(2)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Retrait</span>
                                                @break
                                            @default
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Transfert</span>
                                        @endswitch
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ number_format(random_int(10000, 1000000), 0, ',', ' ') }} XAF</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">Agent {{ random_int(1,5) }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">✓ Complétée</span>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-between items-center">
                    <p class="text-sm text-gray-600">Affichage 1-10 sur 247 transactions</p>
                    <div class="flex space-x-2">
                        <button class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">← Précédent</button>
                        <button class="px-3 py-2 bg-blue-600 text-white rounded-lg">1</button>
                        <button class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">2</button>
                        <button class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">3</button>
                        <button class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Suivant →</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
