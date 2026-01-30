@extends('layouts.app')

@section('title', 'Effectuer un Dépôt - Microfinance')

@section('content')
@section('content')
    <div class="max-w-4xl mx-auto space-y-8">
        {{-- Header Section --}}
        <div class="relative bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-6">
                    <div class="p-4 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-lg shadow-green-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">Effectuer un Dépôt</h1>
                        <p class="text-gray-500 font-medium">Créditez un compte membre instantanément</p>
                    </div>
                </div>
                <a href="{{ route('clients.index') }}"
                    class="px-6 py-3 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition-all">
                    ← Retour
                </a>
            </div>
        </div>

        {{-- Method Selection --}}
        <div id="depositionMethods" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $methods = [
                    [
                        'id' => 'mobile_money',
                        'title' => 'Mobile Money',
                        'icon' => '📱',
                        'desc' => 'Orange, MTN ou Moov Money',
                        'color' => 'blue',
                    ],
                    [
                        'id' => 'cash',
                        'title' => 'Espèces',
                        'icon' => '💵',
                        'desc' => 'Dépôt direct en agence',
                        'color' => 'green',
                    ],
                    [
                        'id' => 'bank_transfer',
                        'title' => 'Virement',
                        'icon' => '🏦',
                        'desc' => 'Transfert inter-bancaire',
                        'color' => 'indigo',
                    ],
                    [
                        'id' => 'check',
                        'title' => 'Chèque',
                        'icon' => '📄',
                        'desc' => 'Remise de chèque certifié',
                        'color' => 'purple',
                    ],
                ];
            @endphp

            @foreach ($methods as $method)
                <button type="button" class="deposit-method-btn group" data-method="{{ $method['id'] }}">
                    <div
                        class="bg-white rounded-3xl p-8 text-left border-2 border-transparent hover:border-blue-500 hover:shadow-2xl transition-all h-full relative overflow-hidden group">
                        <div
                            class="absolute top-0 right-0 p-4 opacity-5 transform group-hover:scale-110 transition-transform">
                            <span class="text-8xl">{{ $method['icon'] }}</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-xl font-extrabold text-gray-900 mb-2">{{ $method['title'] }}</h3>
                            <p class="text-gray-500 text-sm font-medium leading-relaxed">{{ $method['desc'] }}</p>
                            <div class="mt-6 flex items-center text-blue-600 font-bold text-sm">
                                Sélectionner
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-2 transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>

        {{-- Deposit Form --}}
        <form id="depositForm" action="{{ route('client.deposits.store') }}" method="POST"
            class="hidden animate-in fade-in slide-in-from-bottom-5 duration-500">
            @csrf
            <input type="hidden" id="methodInput" name="method" value="">

            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
                <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span id="selectedMethodIcon" class="text-2xl"></span>
                        <h3 class="text-xl font-extrabold text-gray-900">Finaliser le dépôt</h3>
                    </div>
                    <button type="button" id="changeMethodBtn"
                        class="text-sm font-bold text-blue-600 hover:underline">Changer de méthode</button>
                </div>

                <div class="p-8 lg:p-12 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Account Selection --}}
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-700 ml-1">Sélectionner un compte</label>
                            <select name="account_id" id="accountSelect" required
                                class="w-full px-4 py-4 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all shadow-sm">
                                <option value="">-- Choisir un compte --</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">
                                        {{ $account->account_type }} ({{ $account->account_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Amount --}}
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-700 ml-1">Montant à déposer (XAF)</label>
                            <div class="relative group">
                                <input type="number" name="amount" id="amountInput" required min="1000" step="100"
                                    class="w-full px-4 py-4 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-extrabold transition-all shadow-sm"
                                    placeholder="Min: 1 000 XAF" oninput="updateFees()">
                                <span
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold group-focus-within:text-blue-500">XAF</span>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Description (optionnel)</label>
                        <textarea name="description" rows="2"
                            class="w-full px-6 py-4 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-medium transition-all shadow-sm"
                            placeholder="Motif ou référence du dépôt..."></textarea>
                    </div>

                    {{-- Mobile Money Fields --}}
                    <div id="mobilemoneyFields"
                        class="hidden p-6 bg-blue-50/50 rounded-2xl border border-blue-100 animate-in zoom-in duration-300">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-blue-900 ml-1">Numéro de téléphone</label>
                                <input type="tel" name="mobile_number" placeholder="Ex: 677889900"
                                    class="w-full px-4 py-3 bg-white border-0 rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-900 font-bold transition-all shadow-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-blue-900 ml-1">Fournisseur</label>
                                <select name="provider"
                                    class="w-full px-4 py-3 bg-white border-0 rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-900 font-bold transition-all shadow-sm">
                                    <option>Orange Money</option>
                                    <option>MTN Mobile Money</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Fee Summary --}}
                    <div class="bg-gray-900 rounded-3xl p-8 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z" />
                            </svg>
                        </div>
                        <div class="relative z-10 space-y-4">
                            <div class="flex justify-between items-center opacity-60">
                                <span class="text-sm font-bold uppercase tracking-widest">Montant Principal</span>
                                <span class="font-extrabold" id="feeMontant">0 XAF</span>
                            </div>
                            <div class="flex justify-between items-center opacity-60">
                                <span class="text-sm font-bold uppercase tracking-widest">Frais de Transaction</span>
                                <span class="font-extrabold text-blue-400" id="feeAmount">0 XAF</span>
                            </div>
                            <div class="pt-4 border-t border-white/10 flex justify-between items-center">
                                <span class="text-lg font-black uppercase tracking-widest">Total à Déposer</span>
                                <span
                                    class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300"
                                    id="feeTotal">0 XAF</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="flex-1 py-4 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-extrabold rounded-xl shadow-lg shadow-blue-200 hover:shadow-blue-300 hover:scale-[1.02] active:scale-[0.98] transition-all transform uppercase tracking-widest text-sm">
                            Confirmer le dépôt
                        </button>
                        <button type="button" id="backBtn"
                            class="px-8 py-4 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all uppercase tracking-widest text-xs">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>

    <script>
        document.querySelectorAll('.deposit-method-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const method = this.getAttribute('data-method');
                document.getElementById('methodInput').value = method;
                document.getElementById('depositForm').classList.remove('hidden');
                document.getElementById('depositionMethods').classList.add('hidden');
                updateMobileMoneyFields(method);
            });
        });

        document.getElementById('backBtn').addEventListener('click', function() {
            document.getElementById('depositForm').classList.add('hidden');
            document.getElementById('depositionMethods').classList.remove('hidden');
        });

        function updateMobileMoneyFields(method) {
            const mobileFields = document.getElementById('mobilemoneyFields');
            if (method === 'mobile_money') {
                mobileFields.classList.remove('hidden');
            } else {
                mobileFields.classList.add('hidden');
            }
        }

        function updateFees() {
            const amount = parseFloat(document.getElementById('amountInput').value) || 0;
            const method = document.getElementById('methodInput').value;

            // Fee calculation (example: 1% for mobile money, 0.5% for others)
            const feeRate = method === 'mobile_money' ? 0.01 : 0.005;
            const fee = Math.floor(amount * feeRate / 100) * 100; // Round to nearest 100
            const total = amount + fee;

            document.getElementById('feeMontant').textContent = number_format(amount, 0) + ' XAF';
            document.getElementById('feeAmount').textContent = number_format(fee, 0) + ' XAF';
            document.getElementById('feeTotal').textContent = number_format(total, 0) + ' XAF';
        }

        function number_format(num, decimals = 0) {
            return num.toLocaleString('fr-FR', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }
    </script>
@endsection
