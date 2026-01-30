@extends('layouts.app')

@section('title', 'Effectuer un Dépôt - Microfinance')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">Opération</span>
                            <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alimentation
                                Compte</span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Effectuer un Dépôt</h1>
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

        {{-- Method Selection --}}
        <div id="depositionMethods" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $methods = [
                    [
                        'id' => 'mobile_money',
                        'title' => 'Mobile Money',
                        'icon' =>
                            '<div class="flex gap-1"><img src="' .
                            asset('assets/logo_orange.png') .
                            '" class="h-6 w-auto"><img src="' .
                            asset('assets/Mtn-logo-svg.svg') .
                            '" class="h-6 w-auto"></div>',
                        'desc' => 'Orange Money, MTN MoMo',
                        'bg' => 'bg-amber-50',
                        'text' => 'text-amber-600',
                    ],
                    [
                        'id' => 'cash',
                        'title' => 'Espèces',
                        'icon' => '<span class="text-2xl">💵</span>',
                        'desc' => 'Dépôt direct au guichet physique',
                        'bg' => 'bg-emerald-50',
                        'text' => 'text-emerald-600',
                    ],
                    [
                        'id' => 'bank_transfer',
                        'title' => 'Virement',
                        'icon' => '<span class="text-2xl">🏦</span>',
                        'desc' => 'Transfert depuis une autre banque',
                        'bg' => 'bg-blue-50',
                        'text' => 'text-blue-600',
                    ],
                    [
                        'id' => 'check',
                        'title' => 'Chèque',
                        'icon' => '<span class="text-2xl">🎫</span>',
                        'desc' => 'Versement de chèque certifié',
                        'bg' => 'bg-indigo-50',
                        'text' => 'text-indigo-600',
                    ],
                ];
            @endphp

            @foreach ($methods as $method)
                <button type="button" class="deposit-method-btn text-left group" data-method="{{ $method['id'] }}"
                    data-title="{{ $method['title'] }}">
                    <div
                        class="h-full bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 transition-all flex flex-col justify-between group-active:scale-[0.98]">
                        <div class="space-y-4">
                            <div
                                class="w-12 h-12 rounded-xl {{ $method['bg'] }} {{ $method['text'] }} flex items-center justify-center">
                                {!! $method['icon'] !!}
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-bold text-gray-800">{{ $method['title'] }}</h3>
                                <p class="text-sm font-medium text-gray-400 group-hover:text-gray-500">{{ $method['desc'] }}
                                </p>
                            </div>
                        </div>
                        <div
                            class="mt-8 flex items-center text-[10px] font-bold uppercase tracking-widest text-blue-600 group-hover:translate-x-1 transition-transform">
                            Choisir cette méthode
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>

        {{-- Deposit Form --}}
        <form id="depositForm" action="{{ route('client.deposits.store') }}" method="POST" class="hidden space-y-8">
            @csrf
            <input type="hidden" id="methodInput" name="method" value="">

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <div class="flex items-center gap-3">
                        <span id="selectedMethodBadge"
                            class="px-2.5 py-1 bg-blue-600 text-white rounded text-[10px] font-bold uppercase tracking-widest"></span>
                        <h3 class="text-lg font-bold text-gray-800 lowercase first-letter:uppercase">Configuration du dépôt
                        </h3>
                    </div>
                    <button type="button" id="changeMethodBtn"
                        class="text-[10px] font-bold text-blue-600 uppercase tracking-widest hover:underline decoration-2 underline-offset-4">Modifier
                        la méthode</button>
                </div>

                <div class="p-8 lg:p-10 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Account Selection --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Compte
                                de destination</label>
                            <div class="relative">
                                <select name="account_id" id="accountSelect" required
                                    class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-bold text-sm transition-all appearance-none cursor-pointer shadow-sm">
                                    <option value="">Sélectionnez le compte...</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}">
                                            {{ $account->account_type }} ({{ $account->numero_compte }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Amount --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Montant
                                du dépôt</label>
                            <div class="relative">
                                <input type="number" name="amount" id="amountInput" required min="1000" step="100"
                                    class="w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-800 font-black text-lg transition-all shadow-sm"
                                    placeholder="Min: 1 000" oninput="updateFees()">
                                <span
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">XAF</span>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Notes
                            (Optionnel)</label>
                        <textarea name="description" rows="2"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-700 font-medium text-sm transition-all resize-none shadow-sm"
                            placeholder="Référence ou motif particulier..."></textarea>
                    </div>

                    {{-- Mobile Money Fields --}}
                    <div id="mobilemoneyFields" class="hidden p-8 bg-blue-50 rounded-xl border border-blue-100 space-y-6">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-1.5 h-4 bg-blue-600 rounded-full"></span>
                            <h4 class="text-xs font-bold text-blue-900 uppercase tracking-widest">Détails Mobile Money</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <label
                                    class="block text-[10px] font-bold text-blue-800/60 uppercase tracking-widest ml-1">Numéro
                                    Payeur</label>
                                <input type="tel" name="mobile_number" placeholder="Ex: 677889900"
                                    class="w-full h-12 px-4 bg-white border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-800 font-bold transition-all shadow-sm">
                            </div>
                            <div class="space-y-3">
                                <label
                                    class="block text-[10px] font-bold text-blue-800/60 uppercase tracking-widest ml-1">Opérateur</label>
                                <div class="relative">
                                    <select name="provider"
                                        class="w-full h-12 px-4 bg-white border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-800 font-bold text-sm transition-all appearance-none cursor-pointer shadow-sm">
                                        <option value="orange_money">Orange Money</option>
                                        <option value="mtn_momo">MTN Mobile Money</option>
                                    </select>
                                    <div
                                        class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-blue-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 md:col-span-2 space-y-3">
                                <label
                                    class="block text-[10px] font-bold text-blue-800/60 uppercase tracking-widest ml-1">ID
                                    Transaction (Optionnel)</label>
                                <input type="text" name="mobile_transaction_id" placeholder="Si disponible"
                                    class="w-full h-12 px-4 bg-white border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 text-gray-800 font-bold transition-all shadow-sm">
                            </div>
                        </div>
                    </div>

                    {{-- Fee Summary --}}
                    <div class="bg-gray-900 rounded-xl p-8 text-white relative overflow-hidden shadow-xl">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl"></div>
                        <div class="relative z-10 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Montant
                                    Principal</span>
                                <span class="font-bold text-gray-200" id="feeMontant">0 XAF</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Commission
                                    Service</span>
                                <span class="font-bold text-blue-400" id="feeAmount">0 XAF</span>
                            </div>
                            <div class="h-px bg-white/10 my-2"></div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold uppercase tracking-widest">Total Crédité</span>
                                <span class="text-3xl font-black tracking-tighter text-white" id="feeTotal">0 XAF</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4 pt-4">
                        <button type="submit"
                            class="flex-1 py-4 bg-blue-600 text-white text-sm font-bold uppercase tracking-widest rounded-xl shadow-lg hover:bg-blue-700 transition-all active:scale-[0.98] shadow-blue-200">
                            Confirmer le dépôt
                        </button>
                        <button type="button" id="backBtn"
                            class="px-8 py-4 bg-gray-100 text-gray-600 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.deposit-method-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const method = this.getAttribute('data-method');
                    const title = this.getAttribute('data-title');
                    document.getElementById('methodInput').value = method;
                    document.getElementById('selectedMethodBadge').textContent = title;
                    document.getElementById('depositForm').classList.remove('hidden');
                    document.getElementById('depositionMethods').classList.add('hidden');
                    updateMobileMoneyFields(method);
                    updateFees();
                });
            });

            document.getElementById('changeMethodBtn').addEventListener('click', showMethods);
            document.getElementById('backBtn').addEventListener('click', showMethods);

            function showMethods() {
                document.getElementById('depositForm').classList.add('hidden');
                document.getElementById('depositionMethods').classList.remove('hidden');
            }

            function updateMobileMoneyFields(method) {
                const mobileFields = document.getElementById('mobilemoneyFields');
                if (method === 'mobile_money') {
                    mobileFields.classList.remove('hidden');
                } else {
                    mobileFields.classList.add('hidden');
                }
            }

            function updateFees() {
                const amountInput = document.getElementById('amountInput');
                const amount = parseFloat(amountInput.value) || 0;
                const method = document.getElementById('methodInput').value;

                // Fees match ClientController@calculateDepositFee logic
                let rate = 0.005; // default
                if (method === 'mobile_money') rate = 0.01;
                else if (method === 'cash') rate = 0.005;
                else if (method === 'bank_transfer') rate = 0.002;
                else if (method === 'check') rate = 0.003;

                const fee = Math.round(amount * (rate / 100)) * 100;
                const total = amount + fee;

                document.getElementById('feeMontant').textContent = number_format(amount) + ' XAF';
                document.getElementById('feeAmount').textContent = number_format(fee) + ' XAF';
                document.getElementById('feeTotal').textContent = number_format(total) + ' XAF';
            }

            function number_format(num) {
                return new Intl.NumberFormat('fr-FR').format(num);
            }
        </script>
    @endpush
@endsection
