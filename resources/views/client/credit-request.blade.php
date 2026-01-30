@extends('layouts.app')

@section('title', 'Nouvelle Demande de Financement')

@section('content')
    <div class="max-w-5xl mx-auto space-y-8">
        {{-- Header --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <a href="{{ route('client.credits') }}"
                        class="h-12 w-12 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-400 hover:text-blue-600 hover:bg-white hover:border-blue-100 transition-all active:scale-95 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Financement</span>
                            <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nouveau
                                Dossier</span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Demande de Crédit</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Form Section --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-8 md:p-10">
                        <form action="{{ route('client.credits.store') }}" method="POST" class="space-y-8">
                            @csrf

                            {{-- Account Selection --}}
                            <div class="space-y-3">
                                <label for="account_id"
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Compte
                                    de Réception</label>
                                <div class="relative">
                                    <select id="account_id" name="account_id" required
                                        class="w-full h-14 px-6 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer">
                                        <option value="">Sélectionnez le compte bénéficiaire...</option>
                                        @foreach ($accounts as $account)
                                            <option value="{{ $account->id }}"
                                                {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->numero_compte }} [Solde:
                                                {{ number_format($account->balance, 0, ',', ' ') }} XAF]
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        class="absolute inset-y-0 right-6 flex items-center pointer-events-none text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                                @error('account_id')
                                    <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Amount --}}
                                <div class="space-y-3">
                                    <label for="amount"
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Montant
                                        Souhaité</label>
                                    <div class="relative">
                                        <input type="number" id="amount" name="amount" min="10000" step="1000"
                                            value="{{ old('amount') }}" required
                                            class="w-full h-14 px-6 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-black text-lg transition-all"
                                            placeholder="Ex: 500 000">
                                        <div
                                            class="absolute inset-y-0 right-6 flex items-center pointer-events-none text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                            XAF</div>
                                    </div>
                                    @error('amount')
                                        <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Duration --}}
                                <div class="space-y-3">
                                    <label for="duration_months"
                                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Durée
                                        du Remboursement</label>
                                    <div class="relative">
                                        <select id="duration_months" name="duration_months" required
                                            class="w-full h-14 px-6 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer">
                                            @foreach ([3, 6, 12, 18, 24, 36, 48, 60] as $m)
                                                <option value="{{ $m }}"
                                                    {{ old('duration_months') == $m ? 'selected' : '' }}>
                                                    {{ $m }} Mois</option>
                                            @endforeach
                                        </select>
                                        <div
                                            class="absolute inset-y-0 right-6 flex items-center pointer-events-none text-gray-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Purpose --}}
                            <div class="space-y-3">
                                <label for="purpose"
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Objectif
                                    du Financement</label>
                                <textarea id="purpose" name="purpose" rows="4" required
                                    class="w-full px-6 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-medium text-sm transition-all resize-none"
                                    placeholder="Décrivez brièvement l'objet de votre demande (ex: Investissement, fonds de roulement...)">{{ old('purpose') }}</textarea>
                                @error('purpose')
                                    <p class="text-red-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Terms --}}
                            <div class="p-6 bg-blue-50 rounded-xl border border-blue-100 flex gap-4">
                                <div class="flex-shrink-0 mt-0.5">
                                    <input type="checkbox" name="agree_terms" id="agree_terms" value="1" required
                                        class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                </div>
                                <label for="agree_terms"
                                    class="text-xs font-semibold text-gray-600 leading-relaxed cursor-pointer">
                                    Je confirme l'exactitude des informations fournies et accepte que mon dossier soit
                                    soumis à une étude de solvabilité conformément aux conditions générales.
                                </label>
                            </div>

                            <button type="submit"
                                class="w-full py-5 bg-blue-600 text-white text-sm font-bold uppercase tracking-widest rounded-xl shadow-lg hover:bg-blue-700 transition-all active:scale-[0.98]">
                                Soumettre la Demande
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Simulator --}}
                <div class="bg-gray-900 rounded-xl p-8 text-white shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold tracking-tight">Estimatif</h3>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Mensualité</span>
                                <span class="text-blue-400 font-bold" id="est-monthly">0 XAF</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Total
                                    Remboursé</span>
                                <span class="text-gray-200 font-bold" id="est-total">0 XAF</span>
                            </div>
                            <div class="h-px bg-white/10 my-2"></div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Taux
                                    (TAEG)</span>
                                <span class="text-emerald-400 font-bold">12.5%</span>
                            </div>
                        </div>

                        <div class="p-4 bg-white/5 rounded-lg border border-white/10">
                            <p class="text-[10px] text-gray-400 italic leading-relaxed text-center">
                                Simulation à titre indicatif. Le taux final sera déterminé après analyse.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Support --}}
                <div class="bg-indigo-600 rounded-xl p-8 text-white shadow-xl">
                    <div class="space-y-4 text-center">
                        <div class="h-12 w-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold">Besoin d'aide ?</h3>
                        <p class="text-indigo-100 text-xs font-medium">Nos conseillers sont à votre disposition pour vous
                            guider.</p>
                        <a href="tel:#"
                            class="block w-full py-3 bg-white text-indigo-600 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-indigo-50 transition-all">Consulter
                            l'Aide</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const amountInput = document.getElementById('amount');
                const durationSelect = document.getElementById('duration_months');
                const estMonthly = document.getElementById('est-monthly');
                const estTotal = document.getElementById('est-total');

                function updateSimulation() {
                    const amount = parseFloat(amountInput.value) || 0;
                    const months = parseInt(durationSelect.value) || 0;

                    if (amount > 0 && months > 0) {
                        const annualRate = 0.125;
                        const monthlyRate = annualRate / 12;

                        const payment = amount * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 +
                            monthlyRate, months) - 1);
                        const total = payment * months;

                        estMonthly.textContent = new Intl.NumberFormat('fr-FR').format(Math.round(payment)) + ' XAF';
                        estTotal.textContent = new Intl.NumberFormat('fr-FR').format(Math.round(total)) + ' XAF';
                    } else {
                        estMonthly.textContent = '0 XAF';
                        estTotal.textContent = '0 XAF';
                    }
                }

                amountInput.addEventListener('input', updateSimulation);
                durationSelect.addEventListener('change', updateSimulation);
                updateSimulation();
            });
        </script>
    @endpush
@endsection
