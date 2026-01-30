@extends('layouts.app')

@section('title', 'Effectuer un Dépôt')

@section('header')
    <div class="flex items-center space-x-4">
        <a href="{{ route('client.dashboard') }}" class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="font-bold text-2xl text-gray-800">Effectuer un Dépôt</h2>
            <p class="text-gray-600 text-sm mt-1">Demande de dépôt sur votre compte</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <form action="{{ route('client.deposits.store') }}" method="POST">
                @csrf

                {{-- Account Selection --}}
                <div class="mb-6">
                    <label for="account_id" class="block text-sm font-medium text-gray-700 mb-2">Compte à créditer *</label>
                    <select id="account_id" name="account_id" required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Sélectionnez un compte</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                {{ $account->account_number ?? $account->numero_compte }} -
                                {{ ucfirst($account->account_type) }} ({{ number_format($account->balance, 0, ',', ' ') }}
                                XAF)
                            </option>
                        @endforeach
                    </select>
                    @error('account_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Amount --}}
                <div class="mb-6">
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Montant (XAF) *</label>
                    <input type="number" id="amount" name="amount" min="100" step="100"
                        value="{{ old('amount') }}" required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Ex: 10000">
                    <p class="mt-1 text-xs text-gray-500">Montant minimum: 100 XAF</p>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Payment Method --}}
                <div class="mb-6">
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Moyen de paiement
                        *</label>
                    <select id="payment_method" name="payment_method" required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Sélectionnez un moyen</option>
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces (Cash)
                        </option>
                        <option value="orange_money" {{ old('payment_method') == 'orange_money' ? 'selected' : '' }}>Orange
                            Money</option>
                        <option value="mtn_money" {{ old('payment_method') == 'mtn_money' ? 'selected' : '' }}>MTN Mobile
                            Money</option>
                        <option value="virement_bancaire"
                            {{ old('payment_method') == 'virement_bancaire' ? 'selected' : '' }}>Virement Bancaire</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description
                        (optionnel)</label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Motif du dépôt...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info Box --}}
                <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-800">
                            <p class="font-medium mb-1">Information importante</p>
                            <p>Votre demande sera traitée par un caissier. Vous recevrez une notification une fois le dépôt
                                validé.</p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between space-x-4">
                    <a href="{{ route('client.dashboard') }}"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                        Soumettre la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
