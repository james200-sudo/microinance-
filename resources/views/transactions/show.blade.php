@extends('layouts.app')

@section('title', 'Détails de la Transaction')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            Transaction #{{ $transaction->transaction_number ?? $transaction->numero_transaction }}
        </h2>
            <div class="flex items-center gap-3">
                @can('receipt', $transaction)
                    <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                        Imprimer / Télécharger Reçu
                    </a>
                @endcan
                <a href="{{ route('transactions.index') }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center">
            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour à la liste
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Informations Principales -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations Générales</h3>
                    <dl class="grid grid-cols-1 gap-4">
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Type de Transaction</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $transaction->transaction_type === 'retrait'
                                        ? 'bg-red-100 text-red-800'
                                        : ($transaction->transaction_type === 'depot'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-blue-100 text-blue-800') }}">
                                    {{ ucfirst($transaction->transaction_type) }}
                                </span>
                            </dd>
                        </div>
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Montant</dt>
                            <dd class="mt-1 text-lg font-bold text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ number_format($transaction->amount, 0, ',', ' ') }} XAF
                            </dd>
                        </div>
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Date & Heure</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $transaction->created_at->format('d/m/Y à H:i') }}
                            </dd>
                        </div>
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Statut</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                @if ($transaction->status === 'completed')
                                    <span class="text-green-600 font-semibold flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Complétée
                                    </span>
                                @else
                                    <span class="text-gray-600">{{ ucfirst($transaction->status) }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Agent traitant</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $transaction->agent->name ?? 'Système' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Détails du Compte -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Détails Financiers</h3>
                    <dl class="grid grid-cols-1 gap-4">
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Compte Concerné</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <a href="{{ route('accounts.show', $transaction->account) }}"
                                    class="text-blue-600 hover:text-blue-800 hover:underline">
                                    {{ $transaction->account->numero_compte }}
                                </a>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $transaction->account->client->nom_complet ?? 'Client Inconnu' }}</p>
                            </dd>
                        </div>

                        @if ($transaction->recipientAccount)
                            <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Compte Destinataire</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    <a href="{{ route('accounts.show', $transaction->recipientAccount) }}"
                                        class="text-blue-600 hover:text-blue-800 hover:underline">
                                        {{ $transaction->recipientAccount->numero_compte }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Moyen de Paiement</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ str_replace('_', ' ', ucfirst($transaction->payment_method)) }}
                            </dd>
                        </div>

                        @if ($transaction->mobile_transaction_id)
                            <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">ID Mobile Money</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-mono">
                                    {{ $transaction->mobile_transaction_id }}
                                </dd>
                            </div>
                        @endif

                        @if ($transaction->description)
                            <div class="sm:grid sm:grid-cols-3 sm:gap-4 bg-gray-50 p-3 rounded-md mt-2">
                                <dt class="text-sm font-medium text-gray-500">Description</dt>
                                <dd class="mt-1 text-sm text-gray-700 sm:mt-0 sm:col-span-2 italic">
                                    "{{ $transaction->description }}"
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
