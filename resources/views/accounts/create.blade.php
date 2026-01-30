@extends('layouts.app')

@section('title', 'Ouvrir un Compte - EMF')
@section('page-title', 'Ouvrir un nouveau compte')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 bg-gray-50/50">
            <h2 class="text-xl font-bold text-gray-800">Détails du compte</h2>
            <p class="text-sm text-gray-500 mt-1">Remplissez les informations ci-dessous pour ouvrir un nouveau compte</p>
        </div>

        <form action="{{ $client ? route('accounts.client.store', $client) : route('accounts.store') }}" method="POST"
            class="p-8 space-y-6">
            @csrf

            <!-- Client Selection -->
            <div>
                <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">Client</label>
                @if ($client)
                    <div
                        class="p-3 bg-gray-50 rounded-lg border border-gray-200 text-gray-700 font-medium flex items-center">
                        <span
                            class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-3 font-bold">
                            {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                        </span>
                        {{ $client->first_name }} {{ $client->last_name }} ({{ $client->numero_compte }})
                    </div>
                @else
                    <select id="client_id" name="client_id" required
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11 @error('client_id') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                        <option value="">Sélectionnez un client...</option>
                        @foreach ($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->first_name }} {{ $c->last_name }} ({{ $c->numero_compte }})
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Ou <a href="{{ route('clients.create') }}"
                            class="text-blue-600 hover:text-blue-800">créer un nouveau client</a></p>
                @endif
            </div>

            <!-- Account Type -->
            <div>
                <label for="account_type" class="block text-sm font-medium text-gray-700 mb-2">Type de Compte</label>
                <select id="account_type" name="account_type" required onchange="toggleFields()"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                    <option value="epargne" {{ old('account_type') == 'epargne' ? 'selected' : '' }}>Compte Épargne
                    </option>
                    <option value="courant" {{ old('account_type') == 'courant' ? 'selected' : '' }}>Compte Courant
                    </option>
                </select>
                @error('account_type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Savings Fields -->
            <div id="savings_fields">
                <label for="interest_rate" class="block text-sm font-medium text-gray-700 mb-2">Taux d'intérêt (%)</label>
                <div class="relative rounded-md shadow-sm">
                    <input type="number" name="interest_rate" id="interest_rate" step="0.01" min="0"
                        max="100" value="{{ old('interest_rate', 3.5) }}"
                        class="block w-full rounded-lg border-gray-300 pl-4 pr-12 focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                    <div class="absolute inset-y-0 right-0 max-h-11 flex items-center pr-3">
                        <span class="text-gray-500 sm:text-sm">%</span>
                    </div>
                </div>
                <p class="mt-1 text-xs text-gray-500">Taux annuel recommandé : 3.5%</p>
            </div>

            <!-- Current Account Fields -->
            <div id="current_fields" class="hidden">
                <label for="overdraft_limit" class="block text-sm font-medium text-gray-700 mb-2">Découvert Autorisé
                    (XAF)</label>
                <div class="relative rounded-md shadow-sm">
                    <input type="number" name="overdraft_limit" id="overdraft_limit" step="1000" min="0"
                        value="{{ old('overdraft_limit', 0) }}"
                        class="block w-full rounded-lg border-gray-300 pl-4 pr-16 focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                    <div class="absolute inset-y-0 right-0 max-h-11 flex items-center pr-3">
                        <span class="text-gray-500 sm:text-sm">XAF</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ $client ? route('clients.show', $client) : route('accounts.index') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </a>
                <button type="submit"
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm">
                    Créer le compte
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleFields() {
            const type = document.getElementById('account_type').value;
            const savingsFields = document.getElementById('savings_fields');
            const currentFields = document.getElementById('current_fields');

            if (type === 'epargne') {
                savingsFields.classList.remove('hidden');
                currentFields.classList.add('hidden');
            } else {
                savingsFields.classList.add('hidden');
                currentFields.classList.remove('hidden');
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
@endsection
