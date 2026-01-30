@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div
                class="px-8 py-6 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Détail du Paiement</h2>
                        <p class="text-sm font-bold text-gray-400 mt-1 uppercase tracking-widest">Transaction :
                            #{{ $creditPayment->id }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('credit-payments.receipt', $creditPayment) }}" target="_blank"
                        class="px-5 py-2.5 bg-gray-900 text-white font-bold rounded-lg shadow hover:bg-gray-800 transition-all text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Reçu
                    </a>
                    <a href="{{ route('credit-payments.index') }}"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm">
                        Retour
                    </a>
                    <a href="{{ route('credit-payments.edit', $creditPayment) }}"
                        class="px-5 py-2.5 bg-amber-500 text-white font-bold rounded-lg shadow hover:bg-amber-600 transition-all text-sm">
                        Modifier
                    </a>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="p-8 lg:p-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    {{-- Dossier & Bénéficiaire --}}
                    <div class="space-y-8">
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Dossier
                                de Crédit</label>
                            <a href="{{ route('credits.show', $creditPayment->credit_id) }}"
                                class="text-lg font-bold text-blue-600 hover:text-blue-800 flex items-center gap-2 group">
                                <span>#{{ $creditPayment->credit->credit_number }}</span>
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                        <div>
                            <label
                                class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Bénéficiaire</label>
                            <p class="text-base font-bold text-gray-800">{{ $creditPayment->credit->client->full_name }}</p>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Type
                                d'opération</label>
                            <div class="flex items-center gap-3">
                                <span
                                    class="px-3 py-1 bg-blue-50 text-blue-600 border border-blue-100 rounded-full text-[10px] font-bold uppercase tracking-widest">
                                    {{ $creditPayment->type === 'actual_payment' ? 'Encaissement Réel' : 'Échéance Planifiée' }}
                                </span>
                                @php
                                    $sClass = match ($creditPayment->status) {
                                        'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'partially_paid' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        default => 'bg-gray-50 text-gray-500 border-gray-100',
                                    };
                                @endphp
                                <span
                                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest border {{ $sClass }}">
                                    {{ $creditPayment->status === 'paid' ? 'Validé' : ($creditPayment->status === 'partially_paid' ? 'Partiel' : 'En attente') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Montant & Date --}}
                    <div class="space-y-8">
                        <div class="bg-gray-900 rounded-xl p-6 text-white relative overflow-hidden group">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block mb-1">Montant
                                Transaction</label>
                            <p class="text-3xl font-black italic">{{ number_format($creditPayment->amount, 0, ',', ' ') }}
                                <span class="text-xs font-bold opacity-30">XAF</span>
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Date
                                    Valeur</label>
                                <p class="text-base font-bold text-gray-800">
                                    {{ $creditPayment->payment_date ? $creditPayment->payment_date->format('d/m/Y') : ($creditPayment->date_echeance ? $creditPayment->date_echeance->format('d/m/Y') : '-') }}
                                </p>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Mode
                                    Paiement</label>
                                <p class="text-sm font-bold text-blue-600 uppercase tracking-widest">
                                    {{ str_replace('_', ' ', $creditPayment->payment_method ?? 'N/A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Info --}}
                <div
                    class="mt-10 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="flex-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Notes &
                            Observations</label>
                        <p class="text-sm text-gray-600 italic font-medium">
                            "{{ $creditPayment->notes ?? 'Aucun commentaire enregistré.' }}"
                        </p>
                    </div>
                    <div class="md:text-right">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Saisi
                            par</label>
                        <div class="flex items-center gap-2 md:justify-end">
                            <div
                                class="h-6 w-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-bold text-blue-600">
                                {{ substr($creditPayment->performer->name ?? 'S', 0, 1) }}
                            </div>
                            <span
                                class="text-sm font-bold text-gray-800">{{ $creditPayment->performer->name ?? 'Système' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div
            class="p-6 bg-red-50 rounded-xl border border-red-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-red-100 rounded-lg text-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-red-900 uppercase tracking-widest">Zone de Danger</h4>
                    <p class="text-xs text-red-600 font-bold uppercase tracking-widest mt-0.5">La suppression est
                        irréversible</p>
                </div>
            </div>
            <form action="{{ route('credit-payments.destroy', $creditPayment) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-red-700 transition-all">
                    Supprimer l'enregistrement
                </button>
            </form>
        </div>
    </div>
@endsection
