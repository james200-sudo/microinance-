@extends('layouts.app')

@section('title', 'Effectuer un Retrait Sécurisé')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="h-12 w-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 bg-rose-50 text-rose-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Opération</span>
                            <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Retrait de
                                Fonds</span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Effectuer un Retrait</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('client.dashboard') }}"
                        class="px-5 py-2.5 bg-gray-50 border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-white hover:border-blue-100 hover:text-blue-600 transition-all text-sm flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Form Section --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-8 md:p-10">
                        <form action="{{ route('client.withdrawals.store') }}" method="POST" id="withdrawalForm"
                            class="space-y-8">
                            @csrf

                            {{-- Account Selection --}}
                            <div class="space-y-3">
                                <label for="account_id"
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Compte
                                    à Débiter</label>
                                <div class="relative">
                                    <select id="account_id" name="account_id" required
                                        class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer shadow-sm">
                                        <option value="">Sélectionner un compte...</option>
                                        @foreach ($accounts as $account)
                                            <option value="{{ $account->id }}" data-balance="{{ $account->balance }}"
                                                {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->numero_compte }}
                                                ({{ number_format($account->balance, 0, ',', ' ') }} XAF)
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                                @error('account_id')
                                    <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                {{-- Amount --}}
                                <div class="space-y-3">
                                    <label for="amount"
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Montant
                                        à Retirer</label>
                                    <div class="relative">
                                        <input type="number" id="amount" name="amount" min="100" step="100"
                                            value="{{ old('amount') }}" required
                                            class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:bg-white text-gray-800 font-black text-lg transition-all shadow-sm"
                                            placeholder="Min: 1 000">
                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">XAF</span>
                                    </div>
                                    <p id="balanceWarning"
                                        class="text-rose-500 text-[10px] font-bold mt-1 ml-1 hidden flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z">
                                            </path>
                                        </svg>
                                        Solde insuffisant pour cette opération
                                    </p>
                                    @error('amount')
                                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Method --}}
                                {{-- Method --}}
                                <div class="space-y-3" x-data="{ selectedMethod: 'cash' }">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Mode
                                        de Réception</label>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <!-- Cash -->
                                        <div @click="selectedMethod = 'cash'"
                                            :class="selectedMethod === 'cash' ? 'ring-2 ring-blue-500 bg-blue-50' :
                                                'ring-1 ring-gray-200 hover:ring-gray-300'"
                                            class="cursor-pointer rounded-xl p-4 flex flex-col items-center justify-center gap-2 transition-all">
                                            <span class="text-3xl">💵</span>
                                            <span
                                                class="text-xs font-bold text-gray-700 uppercase tracking-wide">Espèces</span>
                                        </div>

                                        <!-- Orange Money -->
                                        <div @click="selectedMethod = 'orange_money'"
                                            :class="selectedMethod === 'orange_money' ? 'ring-2 ring-orange-500 bg-orange-50' :
                                                'ring-1 ring-gray-200 hover:ring-gray-300'"
                                            class="cursor-pointer rounded-xl p-4 flex flex-col items-center justify-center gap-2 transition-all">
                                            <img src="{{ asset('assets/logo_orange.png') }}"
                                                class="h-8 w-auto object-contain" alt="Orange Money">
                                            <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Orange
                                                Money</span>
                                        </div>

                                        <!-- MTN MoMo -->
                                        <div @click="selectedMethod = 'mtn_momo'"
                                            :class="selectedMethod === 'mtn_momo' ? 'ring-2 ring-yellow-500 bg-yellow-50' :
                                                'ring-1 ring-gray-200 hover:ring-gray-300'"
                                            class="cursor-pointer rounded-xl p-4 flex flex-col items-center justify-center gap-2 transition-all">
                                            <img src="{{ asset('assets/Mtn-logo-svg.svg') }}"
                                                class="h-8 w-auto object-contain" alt="MTN MoMo">
                                            <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">MTN
                                                MoMo</span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="method" :value="selectedMethod" id="methodInput">

                                    <!-- Conditional Fields -->
                                    <div x-show="selectedMethod === 'orange_money' || selectedMethod === 'mtn_momo'"
                                        x-transition
                                        class="space-y-4 mt-4 p-4 bg-gray-50 rounded-xl border border-gray-100">

                                        <div class="space-y-2">
                                            <label
                                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Numéro
                                                de téléphone</label>
                                            <input type="tel" name="mobile_number" placeholder="Ex: 677..."
                                                class="w-full h-12 px-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 font-bold">
                                        </div>

                                        <div class="space-y-2">
                                            <label
                                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">ID
                                                Transaction (Optionnel)</label>
                                            <input type="text" name="mobile_transaction_id"
                                                placeholder="Si disponible"
                                                class="w-full h-12 px-4 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 font-bold">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="space-y-3">
                                <label for="description"
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Motif
                                    (Optionnel)</label>
                                <textarea id="description" name="description" rows="2"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-medium text-sm transition-all resize-none shadow-sm"
                                    placeholder="Besoin personnel, Paiement facture...">{{ old('description') }}</textarea>
                            </div>

                            {{-- Terms --}}
                            <div class="p-6 bg-rose-50 rounded-xl border border-rose-100 flex gap-4">
                                <div class="flex-shrink-0 mt-0.5">
                                    <input type="checkbox" name="agree_terms" id="agree_terms" value="1" required
                                        class="h-5 w-5 rounded border-rose-200 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                </div>
                                <label for="agree_terms"
                                    class="text-xs font-semibold text-gray-600 leading-relaxed cursor-pointer">
                                    Je confirme vouloir retirer ce montant de mon compte et je reconnais avoir pris
                                    connaissance des frais applicables.
                                </label>
                            </div>

                            <button type="submit" id="submitBtn"
                                class="w-full py-5 bg-rose-600 text-white text-sm font-bold uppercase tracking-widest rounded-xl shadow-lg shadow-rose-200 hover:bg-rose-700 transition-all active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed">
                                Confirmer la Demande
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Summary Sidebar --}}
            <div class="space-y-6">
                <div class="bg-gray-900 rounded-xl p-8 text-white relative overflow-hidden shadow-xl">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-rose-600/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-rose-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold tracking-tight">Résumé estimé</h3>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Frais de
                                    service (~1.5%)</span>
                                <span class="font-bold text-rose-400" id="est-fee">0 XAF</span>
                            </div>
                            <div class="h-px bg-white/10 my-2"></div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-sm font-bold uppercase tracking-widest text-gray-300">Net décaissé</span>
                                <span class="text-2xl font-black tracking-tighter text-white" id="est-net">0 XAF</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-amber-50 rounded-xl p-6 border border-amber-100 shadow-sm">
                    <div class="flex gap-4">
                        <div
                            class="h-10 w-10 bg-amber-200 rounded-xl flex items-center justify-center text-amber-700 shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-xs font-bold text-amber-900 uppercase tracking-widest">Information</h4>
                            <p class="text-[11px] font-semibold text-amber-800/80 leading-relaxed">
                                Les retraits supérieurs à 1 000 000 XAF peuvent nécessiter une validation supplémentaire en
                                agence pour votre sécurité.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const accountSelect = document.getElementById('account_id');
                const amountInput = document.getElementById('amount');
                const balanceWarning = document.getElementById('balanceWarning');
                const submitBtn = document.getElementById('submitBtn');
                const estFee = document.getElementById('est-fee');
                const estNet = document.getElementById('est-net');

                function updateCalculations() {
                    const selectedOption = accountSelect.options[accountSelect.selectedIndex];
                    const balance = parseFloat(selectedOption.dataset.balance || 0);
                    const amount = parseFloat(amountInput.value || 0);

                    // Fee calculation matches ClientController@calculateWithdrawalFee logic (~1% to 1.5%)
                    const rate = 0.015; // default for estimation
                    const feeValue = Math.round(amount * (rate / 100)) * 100;
                    const netValue = Math.max(0, amount - feeValue);

                    estFee.textContent = new Intl.NumberFormat('fr-FR').format(feeValue) + ' XAF';
                    estNet.textContent = new Intl.NumberFormat('fr-FR').format(netValue) + ' XAF';

                    if (amount > balance && amount > 0) {
                        balanceWarning.classList.remove('hidden');
                        submitBtn.disabled = true;
                    } else {
                        balanceWarning.classList.add('hidden');
                        submitBtn.disabled = false;
                    }
                }

                accountSelect.addEventListener('change', updateCalculations);
                amountInput.addEventListener('input', updateCalculations);
            });
        </script>
    @endpush
@endsection
