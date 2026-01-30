@extends('layouts.app')

@section('title', 'Rapport Clients')

@section('header')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-extrabold text-3xl text-gray-900 leading-tight">
                Rapport Portefeuille Clients
            </h2>
            <p class="text-gray-500 mt-1 font-medium">Vue d'ensemble et statistiques de votre base client</p>
        </div>
        <a href="{{ route('reports.index') }}"
            class="inline-flex items-center px-6 py-3 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl shadow-sm hover:bg-gray-50 hover:border-gray-300 transition-all transform hover:scale-[1.02]">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour aux Rapports
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100">
        <div
            class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 flex justify-between items-center">
            <h3 class="text-lg font-extrabold text-blue-900">Liste Détaillée des Clients</h3>
            <div class="flex items-center gap-2 px-4 py-2 bg-blue-100/50 rounded-xl border border-blue-200">
                <span class="text-sm font-bold text-blue-700">{{ $clients->total() }}</span>
                <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Membres Actifs</span>
            </div>
        </div>

        <div class="overflow-x-auto whitespace-nowrap">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Client
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Contact
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Localisation
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Activité
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Comptes
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Statut
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-widest">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($clients as $client)
                        <tr class="hover:bg-blue-50/50 transition-all group">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 relative">
                                        <div
                                            class="h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-lg group-hover:scale-110 transition-transform">
                                            {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                        </div>
                                        @if ($client->is_active)
                                            <div
                                                class="absolute -bottom-1 -right-1 h-4 w-4 bg-green-500 border-2 border-white rounded-full">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div
                                            class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ $client->first_name }} {{ $client->last_name }}
                                        </div>
                                        <div class="text-[10px] text-gray-400 uppercase tracking-tight font-bold">CNI:
                                            {{ $client->cni_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-700">{{ $client->phone }}</div>
                                <div class="text-xs text-gray-400">{{ $client->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center text-sm text-gray-600 font-medium">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $client->city }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-gray-100 text-gray-600 text-[10px] font-extrabold uppercase tracking-widest rounded-lg">
                                    {{ $client->activity_type ?? 'Général' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div
                                    class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-full font-bold text-xs ring-1 ring-blue-100">
                                    {{ $client->accounts->count() }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 inline-flex text-[10px] items-center font-extrabold uppercase tracking-widest rounded-full {{ $client->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $client->is_active ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                    {{ $client->is_active ? 'Actif' : 'Suspendu' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('clients.show', $client) }}"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-800 to-gray-900 text-white text-xs font-bold rounded-xl hover:shadow-lg transition-all transform hover:scale-105">
                                    Détails →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-extrabold text-gray-900">Aucune donnée disponible</h3>
                                    <p class="text-gray-500 mt-2 font-medium">Commencez par enregistrer des clients pour
                                        voir les statistiques.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clients->hasPages())
            <div class="px-6 py-6 border-t border-gray-100 bg-gray-50/50">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
@endsection
