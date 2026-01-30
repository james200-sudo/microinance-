@extends('layouts.app')

@section('title', 'Détails du Client - EMF')
@section('page-title', $client->first_name . ' ' . $client->last_name)

@section('topbar-actions')
    <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary">Éditer</a>
@endsection

@section('content')
    <div class="space-y-6">
        {{-- Profile Header Card --}}
        <div class="relative bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-700"></div>
            <div class="px-8 pb-8">
                <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                    <div class="relative">
                        <div class="h-32 w-32 rounded-2xl bg-white p-2 shadow-xl border border-gray-100">
                            <div
                                class="h-full w-full rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-4xl font-bold">
                                {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 text-center md:text-left pt-4">
                        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                            <h1 class="text-3xl font-bold text-gray-900">{{ $client->first_name }}
                                {{ $client->last_name }}</h1>
                            <span
                                class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-200">
                                {{ $client->is_active ? '● Actif' : '○ Inactif' }}
                            </span>
                        </div>
                        <p class="text-gray-500 font-bold mt-1 uppercase tracking-widest text-xs">
                            Numéro Client: <span class="text-blue-600 font-bold">{{ $client->account_number }}</span>
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('clients.edit', $client) }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition-all transform hover:scale-[1.02]">
                            Modifier le Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Personal Info Card --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-800">Informations Personnelles</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nom Complet
                                    </p>
                                    <p class="text-sm font-bold text-gray-900">{{ $client->first_name }}
                                        {{ $client->last_name }}</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Téléphone</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $client->phone }}</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Adresse Email
                                    </p>
                                    <p class="text-sm font-bold text-gray-900">{{ $client->email ?? 'Non fourni' }}</p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Numéro CNI</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $client->cni_number }}</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Localisation
                                    </p>
                                    <p class="text-sm font-bold text-gray-900">{{ $client->city }}, {{ $client->region }}
                                    </p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Date
                                        d'Inscription</p>
                                    <p class="text-sm font-bold text-gray-900">
                                        {{ $client->created_at ? $client->created_at->format('d/m/Y') : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bank Accounts Table --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-800">Comptes Bancaires</h3>
                        <a href="{{ route('accounts.create', ['client_id' => $client->id]) }}"
                            class="px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition-colors">
                            Nouveau Compte
                        </a>
                    </div>
                    @if ($client->accounts && $client->accounts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                                            N° Compte</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                                            Type</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                                            Solde</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($client->accounts as $account)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                                {{ $account->account_number }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="px-2 py-1 bg-gray-100 rounded text-[10px] font-bold uppercase text-gray-600">{{ $account->account_type }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600">
                                                {{ number_format($account->balance, 0, ',', ' ') }} XAF</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                                <a href="{{ route('accounts.show', $account) }}"
                                                    class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline">Détails
                                                    →</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-10 text-center">
                            <p class="text-sm font-bold text-gray-500 italic">Aucun compte bancaire actif</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar Activity Info --}}
            <div class="space-y-6">
                <div class="bg-gray-900 p-6 rounded-xl shadow-lg text-white">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">Aperçu Activité</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Type d'Activité
                            </p>
                            <p class="text-md font-bold">{{ ucfirst($client->activity_type) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Solde Total</p>
                            <p class="text-2xl font-bold text-blue-400">
                                {{ number_format($client->total_balance ?? 0, 0, ',', ' ') }} <span
                                    class="text-xs">XAF</span></p>
                        </div>
                        <div class="pt-4 border-t border-gray-800">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Description</p>
                            <p class="text-xs leading-relaxed text-gray-400 italic">
                                "{{ $client->activity_description ?? 'Aucune description.' }}"</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 text-center">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Limite de Crédit</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($client->credit_max ?? 0, 0, ',', ' ') }}
                    </p>
                    <p class="text-[10px] font-bold text-blue-600 uppercase mt-1 tracking-widest">Francs CFA</p>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- @endsection --}}
