@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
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
                        <h2 class="text-xl font-bold text-gray-800">Enregistrer un Remboursement</h2>
                        <p class="text-sm font-bold text-gray-400 mt-1 uppercase tracking-widest">
                            Crédit : {{ $credit ? $credit->credit_number : 'Sélectionnez un dossier' }}
                        </p>
                    </div>
                </div>
                <a href="{{ $credit ? route('credits.show', $credit) : route('credits.index') }}"
                    class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm">
                    Annuler
                </a>
            </div>
            @if (!$credit)
                <!-- Selection Card -->
                <div class="px-8 py-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 tracking-tight">Rechercher un Crédit Actif</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-0.5">Dossier à rembourser
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('credits.rembourser.create') }}" method="GET"
                        class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <select name="credit_id" required
                                class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all appearance-none cursor-pointer">
                                <option value="">-- Sélectionnez un dossier de crédit --</option>
                                @foreach ($credits as $c)
                                    <option value="{{ $c->id }}">
                                        {{ $c->credit_number }} | {{ $c->client->full_name }} (Reste:
                                        {{ number_format($c->balance_remaining, 0) }} XAF)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                            class="h-12 px-10 bg-blue-600 text-white rounded-xl font-bold text-sm uppercase tracking-widest shadow hover:bg-blue-700 transition-all">
                            Suivant
                        </button>
                    </form>
                </div>
            @endif
        </div>

        @if ($credit)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Resume Financier Section -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-gray-900 rounded-xl shadow-lg p-6 text-white relative overflow-hidden group">
                        <h3 class="text-sm font-bold mb-6 flex items-center gap-2 uppercase tracking-widest text-gray-400">
                            <span class="p-1.5 bg-blue-600 rounded-lg text-white">📊</span>
                            État du Dossier
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block mb-1">Emprunteur</label>
                                <p class="text-base font-bold">{{ $credit->client->full_name }}</p>
                            </div>

                            <div class="bg-white/5 border border-white/10 rounded-xl p-4">
                                <span class="text-[10px] font-bold text-rose-400 uppercase tracking-widest block mb-1">Reste
                                    à payer</span>
                                <p class="text-2xl font-black text-white italic">
                                    {{ number_format($credit->balance_remaining, 0) }} <span
                                        class="text-[10px] font-bold opacity-30">XAF</span>
                                </p>

                                <div class="mt-4 pt-4 border-t border-white/5 space-y-2">
                                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-tighter">
                                        <span class="text-gray-500">Total dû</span>
                                        <span class="text-gray-300">{{ number_format($credit->total_to_repay, 0) }}
                                            XAF</span>
                                    </div>
                                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-tighter">
                                        <span class="text-emerald-400">Déjà réglé</span>
                                        <span class="text-emerald-400">{{ number_format($credit->amount_paid, 0) }}
                                            XAF</span>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full bg-white/10 rounded-full h-1.5 overflow-hidden">
                                @php $progress = $credit->total_to_repay > 0 ? min(100, ($credit->amount_paid / $credit->total_to_repay) * 100) : 0; @endphp
                                <div class="bg-blue-600 h-full rounded-full transition-all duration-1000"
                                    style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire Section -->
                <div class="lg:col-span-2">
                    <form action="{{ route('credit-payments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="credit_id" value="{{ $credit->id }}">

                        <div class="space-y-6">
                            <!-- Echeance Selection -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Lier
                                    à une échéance</label>
                                <select name="installment_id"
                                    class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all appearance-none cursor-pointer">
                                    <option value="">-- Paiement libre (Répartition automatique) --</option>
                                    @foreach ($credit->payments as $inst)
                                        <option value="{{ $inst->id }}"
                                            {{ isset($selectedInstallmentId) && $selectedInstallmentId == $inst->id ? 'selected' : '' }}>
                                            Échéance {{ $inst->numero_echeance }} | 📅
                                            {{ $inst->date_echeance->format('d/m/Y') }} |
                                            ({{ number_format($inst->amount, 0) }} XAF)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Montant
                                        (XAF)</label>
                                    <input type="number" name="amount" required step="0.01"
                                        value="{{ $credit->payments->where('status', '!=', 'paid')->first()->amount ?? '' }}"
                                        class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold text-lg transition-all text-center">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Date
                                        Transaction</label>
                                    <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}"
                                        class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all">
                                </div>
                            </div>

                            <!-- Mode de Paiement -->
                            <div class="space-y-2" x-data="{ selectedPayment: 'cash' }">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Mode
                                    de Paiement</label>
                                <div class="grid grid-cols-3 gap-4">
                                    <!-- Cash Card -->
                                    <label
                                        class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-blue-500 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 transition-all group">
                                        <input type="radio" name="payment_method" value="cash"
                                            @click="selectedPayment = 'cash'" checked class="sr-only">
                                        <span class="text-2xl mb-1">💵</span>
                                        <span
                                            class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-blue-600">Espèces</span>
                                    </label>

                                    <!-- Orange Money Card -->
                                    <label
                                        class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-orange-500 has-[:checked]:border-orange-600 has-[:checked]:bg-orange-50 transition-all group">
                                        <input type="radio" name="payment_method" value="orange_money"
                                            @click="selectedPayment = 'orange_money'" class="sr-only">
                                        <img src="{{ asset('assets/logo_orange.png') }}" alt="Orange Money"
                                            class="h-8 w-auto object-contain mb-1" />
                                        <span
                                            class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-orange-600">ORANGE</span>
                                    </label>

                                    <!-- MTN MoMo Card -->
                                    <label
                                        class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-yellow-500 has-[:checked]:border-yellow-600 has-[:checked]:bg-yellow-50 transition-all group">
                                        <input type="radio" name="payment_method" value="mtn_momo"
                                            @click="selectedPayment = 'mtn_momo'" class="sr-only">
                                        <img src="{{ asset('assets/Mtn-logo-svg.svg') }}" alt="MTN Mobile Money"
                                            class="h-8 w-auto object-contain mb-1" />
                                        <span
                                            class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-yellow-600">MTN</span>
                                    </label>
                                </div>

                                <!-- Conditional Mobile Transaction ID field -->
                                <div x-show="selectedPayment === 'orange_money' || selectedPayment === 'mtn_momo'"
                                    x-transition class="mt-4">
                                    <label for="mobile_transaction_id_credit"
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">
                                        Référence Transaction Mobile *
                                    </label>
                                    <input type="text" id="mobile_transaction_id_credit" name="mobile_transaction_id"
                                        placeholder="Ex: OM123456789 ou MM987654321"
                                        class="mt-1 w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all" />
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Notes
                                    &
                                    Observations</label>
                                <textarea name="notes" rows="2"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-medium transition-all"
                                    placeholder="Référence, déposant..."></textarea>
                            </div>

                            <button type="submit"
                                class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold text-base uppercase tracking-widest shadow-lg hover:bg-blue-700 transition-all transform active:scale-[0.98]">
                                Valider l'Encaissement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
    </div>
    @endif
    </div>
@endsection
