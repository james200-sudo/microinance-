@extends('layouts.app')

@section('title', 'Nouvelle Transaction')

@section('header')
    <h2 class="font-bold text-2xl text-gray-800 leading-tight">
        Nouvelle Transaction
    </h2>
@endsection

@push('styles')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Custom Select2 styling to match Tailwind */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
            padding-left: 0;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3b82f6;
            outline: 2px solid transparent;
            outline-offset: 2px;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .select2-dropdown {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }

        .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem;
        }

        .select2-results__option--highlighted {
            background-color: #3b82f6 !important;
        }
    </style>
@endpush

@section('content')
    <div x-data="{ activeTab: 'depot' }" class="space-y-6">
        <!-- Tabs Navigation -->
        <div class="bg-white rounded-lg shadow p-2 inline-flex space-x-2 w-full sm:w-auto">
            <button @click="activeTab = 'depot'"
                :class="{ 'bg-blue-100 text-blue-700 font-semibold shadow-sm': activeTab === 'depot', 'text-gray-600 hover:bg-gray-100': activeTab !== 'depot' }"
                class="flex-1 sm:flex-none px-6 py-2.5 rounded-md text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2">
                💰 Dépôt
            </button>
            <button @click="activeTab = 'retrait'"
                :class="{ 'bg-red-100 text-red-700 font-semibold shadow-sm': activeTab === 'retrait', 'text-gray-600 hover:bg-gray-100': activeTab !== 'retrait' }"
                class="flex-1 sm:flex-none px-6 py-2.5 rounded-md text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2">
                🏦 Retrait
            </button>
            <button @click="activeTab = 'transfert'"
                :class="{ 'bg-purple-100 text-purple-700 font-semibold shadow-sm': activeTab === 'transfert', 'text-gray-600 hover:bg-gray-100': activeTab !== 'transfert' }"
                class="flex-1 sm:flex-none px-6 py-2.5 rounded-md text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2">
                🔄 Transfert
            </button>
        </div>

        <!-- Dépôt Form -->
        <div x-show="activeTab === 'depot'" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200"
            style="display: none;">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Effectuer un Dépôt</h3>
                <form action="{{ route('transactions.depot') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="account_id_depot" class="block text-sm font-medium text-gray-700">Compte
                                Bénéficiaire *</label>
                            <select id="account_id_depot" name="account_id"
                                class="select2-account mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
                                required>
                                <option value="">-- Sélectionner un compte --</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->numero_compte }} -
                                        {{ $account->client->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="montant_depot" class="block text-sm font-medium text-gray-700">Montant (XAF)
                                *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="montant" id="montant_depot"
                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 pr-12 sm:text-sm border-gray-300 rounded-md"
                                    placeholder="0" min="100" step="100" required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">XAF</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div x-data="{ selectedPayment: 'cash' }">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Méthode de Paiement *</label>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <!-- Cash Card -->
                            <div @click="selectedPayment = 'cash'"
                                :class="selectedPayment === 'cash' ? 'ring-2 ring-blue-500 bg-blue-50' :
                                    'ring-1 ring-gray-300 hover:ring-gray-400'"
                                class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                <div class="text-5xl">💵</div>
                                <span class="text-sm font-bold text-gray-700">Espèces (Cash)</span>
                            </div>

                            <!-- Orange Money Card -->
                            <div @click="selectedPayment = 'orange_money'"
                                :class="selectedPayment === 'orange_money' ? 'ring-2 ring-orange-500 bg-orange-50' :
                                    'ring-1 ring-gray-300 hover:ring-gray-400'"
                                class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                <img src="{{ asset('assets/logo_orange.png') }}" alt="Orange Money"
                                    class="h-12 w-auto object-contain" />
                                <span class="text-sm font-bold text-gray-700">Orange Money</span>
                            </div>

                            <!-- MTN MoMo Card -->
                            <div @click="selectedPayment = 'mtn_momo'"
                                :class="selectedPayment === 'mtn_momo' ? 'ring-2 ring-yellow-500 bg-yellow-50' :
                                    'ring-1 ring-gray-300 hover:ring-gray-400'"
                                class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                <img src="{{ asset('assets/Mtn-logo-svg.svg') }}" alt="MTN Mobile Money"
                                    class="h-12 w-auto object-contain" />
                                <span class="text-sm font-bold text-gray-700">MTN Mobile Money</span>
                            </div>
                        </div>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" name="payment_method" :value="selectedPayment" />

                        <!-- Conditional Mobile Transaction ID field -->
                        <div x-show="selectedPayment === 'orange_money' || selectedPayment === 'mtn_momo'" x-transition
                            class="mt-4">
                            <label for="mobile_transaction_id_depot" class="block text-sm font-medium text-gray-700">
                                Référence Transaction Mobile *
                            </label>
                            <input type="text" id="mobile_transaction_id_depot" name="mobile_transaction_id"
                                placeholder="Ex: OM123456789 ou MM987654321"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" />
                        </div>
                    </div>

                    <div>
                        <label for="reference_externe" class="block text-sm font-medium text-gray-700">Référence
                            Externe</label>
                        <input type="text" name="reference_externe" id="reference_externe"
                            class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md mt-1"
                            placeholder="N° transaction">
                    </div>


                    <div>
                        <label for="description_depot" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description_depot" name="description" rows="3"
                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md mt-1"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Enregistrer le Dépôt
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Retrait Form -->
        <div x-show="activeTab === 'retrait'"
            class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200" style="display: none;">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Effectuer un Retrait</h3>
                <form action="{{ route('transactions.retrait') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="account_id_retrait" class="block text-sm font-medium text-gray-700">Compte
                                Débiteur
                                *</label>
                            <select id="account_id_retrait" name="account_id"
                                class="select2-account mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm rounded-md"
                                required>
                                <option value="">-- Sélectionner un compte --</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->numero_compte }} -
                                        {{ $account->client->full_name }} (Solde:
                                        {{ number_format($account->balance, 0, ',', ' ') }} XAF)</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="montant_retrait" class="block text-sm font-medium text-gray-700">Montant (XAF)
                                *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="montant" id="montant_retrait"
                                    class="focus:ring-red-500 focus:border-red-500 block w-full pl-4 pr-12 sm:text-sm border-gray-300 rounded-md"
                                    placeholder="0" min="100" step="100" required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">XAF</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-1 md:col-span-2" x-data="{ selectedPayment: 'cash' }">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Méthode de Paiement *</label>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <!-- Cash Card -->
                                <div @click="selectedPayment = 'cash'"
                                    :class="selectedPayment === 'cash' ? 'ring-2 ring-red-500 bg-red-50' :
                                        'ring-1 ring-gray-300 hover:ring-gray-400'"
                                    class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                    <div class="text-5xl">💵</div>
                                    <span class="text-sm font-bold text-gray-700">Espèces (Cash)</span>
                                </div>

                                <!-- Orange Money Card -->
                                <div @click="selectedPayment = 'orange_money'"
                                    :class="selectedPayment === 'orange_money' ? 'ring-2 ring-orange-500 bg-orange-50' :
                                        'ring-1 ring-gray-300 hover:ring-gray-400'"
                                    class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                    <img src="{{ asset('assets/logo_orange.png') }}" alt="Orange Money"
                                        class="h-12 w-auto object-contain" />
                                    <span class="text-sm font-bold text-gray-700">Orange Money</span>
                                </div>

                                <!-- MTN MoMo Card -->
                                <div @click="selectedPayment = 'mtn_momo'"
                                    :class="selectedPayment === 'mtn_momo' ? 'ring-2 ring-yellow-500 bg-yellow-50' :
                                        'ring-1 ring-gray-300 hover:ring-gray-400'"
                                    class="cursor-pointer rounded-lg p-6 transition-all hover:shadow-md flex flex-col items-center justify-center gap-3">
                                    <img src="{{ asset('assets/Mtn-logo-svg.svg') }}" alt="MTN Mobile Money"
                                        class="h-12 w-auto object-contain" />
                                    <span class="text-sm font-bold text-gray-700">MTN Mobile Money</span>
                                </div>
                            </div>

                            <!-- Hidden input for form submission -->
                            <input type="hidden" name="moyen_paiement" :value="selectedPayment" />

                            <!-- Conditional Mobile Transaction ID field -->
                            <div x-show="selectedPayment === 'orange_money' || selectedPayment === 'mtn_momo'" x-transition
                                class="mt-4">
                                <label for="mobile_transaction_id_retrait"
                                    class="block text-sm font-medium text-gray-700">
                                    Référence Transaction Mobile *
                                </label>
                                <input type="text" id="mobile_transaction_id_retrait" name="mobile_transaction_id"
                                    placeholder="Ex: OM123456789 ou MM987654321"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="description_retrait"
                            class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description_retrait" name="description" rows="3"
                            class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md mt-1"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Enregistrer le Retrait
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transfert Form -->
        <div x-show="activeTab === 'transfert'"
            class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200" style="display: none;">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Transfert entre Comptes</h3>
                <form action="{{ route('transactions.transfert') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="account_id_source" class="block text-sm font-medium text-gray-700">Compte Source
                                *</label>
                            <select id="account_id_source" name="account_id"
                                class="select2-account mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm rounded-md"
                                required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->numero_compte }} -
                                        {{ $account->client->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="account_destinataire_id" class="block text-sm font-medium text-gray-700">Compte
                                Destinataire *</label>
                            <select id="account_destinataire_id" name="account_destinataire_id"
                                class="select2-account mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm rounded-md"
                                required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->numero_compte }} -
                                        {{ $account->client->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="montant_transfert" class="block text-sm font-medium text-gray-700">Montant à
                                Transférer (XAF) *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="montant" id="montant_transfert"
                                    class="focus:ring-purple-500 focus:border-purple-500 block w-full pl-4 pr-12 sm:text-sm border-gray-300 rounded-md"
                                    placeholder="0" min="100" step="100" required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">XAF</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="description_transfert"
                            class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description_transfert" name="description" rows="3"
                            class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 rounded-md mt-1"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Effectuer le Transfert
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 on all account selectors
            $('.select2-account').select2({
                placeholder: "Rechercher un compte...",
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() {
                        return "Aucun compte trouvé";
                    },
                    searching: function() {
                        return "Recherche en cours...";
                    },
                    inputTooShort: function() {
                        return "Saisissez au moins 1 caractère";
                    }
                }
            });
        });
    </script>
@endpush
