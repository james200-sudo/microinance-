@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-100 bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Nouvelle Demande de Crédit</h2>
                        <p class="text-sm font-bold text-gray-400 mt-1 uppercase tracking-widest">Ouverture de dossier de
                            prêt</p>
                    </div>
                </div>
            </div>

            <div class="p-8 lg:p-10">
                <form action="{{ route('credits.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Client Selection --}}
                        <div class="md:col-span-2 space-y-2">
                            <label for="client_id" class="block text-sm font-bold text-gray-700 ml-1">Client *</label>
                            <select id="client_id" name="client_id" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                                <option value="">Sélectionnez un client</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->full_name }} - {{ $client->phone }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Account Selection --}}
                        <div class="md:col-span-2 space-y-2">
                            <label for="account_id" class="block text-sm font-bold text-gray-700 ml-1">Compte de versement
                                *</label>
                            <select id="account_id" name="account_id" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                                <option value="">Sélectionnez d'abord un client</option>
                            </select>
                            @error('account_id')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Amount --}}
                        <div class="space-y-2">
                            <label for="amount" class="block text-sm font-bold text-gray-700 ml-1">Montant (XAF) *</label>
                            <input type="number" id="amount" name="amount" min="10000" step="1000"
                                value="{{ old('amount') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                            @error('amount')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Interest Rate --}}
                        <div class="space-y-2">
                            <label for="interest_rate" class="block text-sm font-bold text-gray-700 ml-1">Taux d'intérêt (%)
                                *</label>
                            <input type="number" id="interest_rate" name="interest_rate" min="0" max="100"
                                step="0.1" value="{{ old('interest_rate', 2.5) }}" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                            @error('interest_rate')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Duration --}}
                        <div class="space-y-2">
                            <label for="duration_months" class="block text-sm font-bold text-gray-700 ml-1">Durée (mois)
                                *</label>
                            <select id="duration_months" name="duration_months" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                                <option value="">Sélectionnez</option>
                                @foreach ([3, 6, 12, 18, 24, 36, 48, 60] as $months)
                                    <option value="{{ $months }}"
                                        {{ old('duration_months') == $months ? 'selected' : '' }}>{{ $months }} mois
                                    </option>
                                @endforeach
                            </select>
                            @error('duration_months')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="space-y-2">
                            <label for="status" class="block text-sm font-bold text-gray-700 ml-1">Statut *</label>
                            <select id="status" name="status" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente
                                </option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approuvé
                                </option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejeté
                                </option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Purpose --}}
                        <div class="md:col-span-2 space-y-2">
                            <label for="purpose" class="block text-sm font-bold text-gray-700 ml-1">Objet du crédit
                                *</label>
                            <textarea id="purpose" name="purpose" rows="3" required
                                class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">{{ old('purpose') }}</textarea>
                            @error('purpose')
                                <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-4 pt-8">
                        <button type="submit"
                            class="flex-1 py-4 px-6 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition-all">
                            Créer le crédit
                        </button>
                        <a href="{{ route('credits.index') }}"
                            class="px-8 py-4 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all text-center">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const clientSelect = document.getElementById('client_id');
                    const accountSelect = document.getElementById('account_id');

                    clientSelect.addEventListener('change', function() {
                        const clientId = this.value;
                        accountSelect.innerHTML = '<option value="">Chargement...</option>';

                        if (clientId) {
                            fetch(`/api/clients/${clientId}/accounts`)
                                .then(response => response.json())
                                .then(accounts => {
                                    accountSelect.innerHTML =
                                        '<option value="">Sélectionnez un compte</option>';
                                    accounts.forEach(account => {
                                        const option = document.createElement('option');
                                        option.value = account.id;
                                        option.textContent =
                                            `${account.account_number || account.numero_compte} - ${account.account_type} (${new Intl.NumberFormat('fr-FR').format(account.balance)} XAF)`;
                                        accountSelect.appendChild(option);
                                    });
                                })
                                .catch(error => {
                                    accountSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                                    console.error('Error:', error);
                                });
                        } else {
                            accountSelect.innerHTML = '<option value="">Sélectionnez d\'abord un client</option>';
                        }
                    });
                });
            </script>
        @endpush
    @endsection
