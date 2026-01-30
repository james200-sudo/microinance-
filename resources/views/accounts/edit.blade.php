@extends('layouts.app')

@section('title', 'Modifier Compte - EMF')
@section('page-title', 'Modifier le Compte ' . $account->account_number)

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Modification du compte</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Client : {{ $account->client->first_name }} {{ $account->client->last_name }}
                </p>
            </div>
            <span
                class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $account->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $account->is_active ? 'Actif' : 'Inactif' }}
            </span>
        </div>

        <form action="{{ route('accounts.update', $account) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Non-editable Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Numéro de Compte</label>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 text-gray-700 font-medium">
                        {{ $account->numero_compte }}
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Type de Compte</label>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 text-gray-700 font-medium">
                        {{ ucfirst($account->account_type) }}
                    </div>
                </div>
            </div>

            <!-- Editable Fields -->
            @if ($account->account_type === 'epargne')
                <div>
                    <label for="interest_rate" class="block text-sm font-medium text-gray-700 mb-2">Taux d'intérêt
                        (%)</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="number" name="interest_rate" id="interest_rate" step="0.01" min="0"
                            max="100" value="{{ old('interest_rate', $account->interest_rate) }}"
                            class="block w-full rounded-lg border-gray-300 pl-4 pr-12 focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                        <div class="absolute inset-y-0 right-0 max-h-11 flex items-center pr-3">
                            <span class="text-gray-500 sm:text-sm">%</span>
                        </div>
                    </div>
                    @error('interest_rate')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            @if ($account->account_type === 'courant')
                <div>
                    <label for="overdraft_limit" class="block text-sm font-medium text-gray-700 mb-2">Découvert Autorisé
                        (XAF)</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="number" name="overdraft_limit" id="overdraft_limit" step="1000" min="0"
                            value="{{ old('overdraft_limit', $account->overdraft_limit) }}"
                            class="block w-full rounded-lg border-gray-300 pl-4 pr-16 focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                        <div class="absolute inset-y-0 right-0 max-h-11 flex items-center pr-3">
                            <span class="text-gray-500 sm:text-sm">XAF</span>
                        </div>
                    </div>
                    @error('overdraft_limit')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Status -->
            <div>
                <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">Statut du compte</label>
                <select id="is_active" name="is_active"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm h-11">
                    <option value="1" {{ old('is_active', $account->is_active) ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ !old('is_active', $account->is_active) ? 'selected' : '' }}>Inactif
                        (Suspendu)</option>
                </select>
                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('accounts.show', $account) }}"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </a>
                <button type="submit"
                    class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
@endsection
