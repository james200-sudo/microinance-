@extends('layouts.app')

@section('title', 'Rapport Portefeuille')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Rapport Portefeuille
            </h2>
            <p class="text-gray-600 mt-1">Analyse des actifs et dépôts</p>
        </div>
        <a href="{{ route('reports.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
            ← Retour aux Rapports
        </a>
    </div>
@endsection

@section('content')
    <!-- Global Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-blue-600">
            <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Solde Total Dépôts</div>
            <div class="mt-2 text-3xl font-extrabold text-blue-700">{{ number_format($stats['solde_total'], 0, ',', ' ') }}
                <span class="text-sm text-gray-500 font-normal">XAF</span></div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-indigo-600">
            <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Nombre de Comptes</div>
            <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ $stats['nombre_comptes'] }}</div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-green-600">
            <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Solde Moyen</div>
            <div class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($stats['solde_moyen'], 0, ',', ' ') }} XAF
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-purple-600">
            <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Solde Maximum</div>
            <div class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($stats['solde_max'], 0, ',', ' ') }} XAF
            </div>
        </div>
    </div>

    <!-- Accounts List -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Détail des Comptes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Numéro
                            Compte</th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titulaire
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Solde
                            (XAF)</th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                            Ouverture</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($comptes as $compte)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $compte->account_number ?? $compte->numero_compte }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $compte->client->full_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ ucfirst($compte->account_type) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ number_format($compte->balance, 0, ',', ' ') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $compte->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $compte->is_active ? 'Actif' : 'Fermé' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $compte->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Aucun compte trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comptes->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $comptes->links() }}
            </div>
        @endif
    </div>
@endsection
