@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div
                class="px-8 py-6 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Modifier le Paiement</h2>
                        <p class="text-sm font-bold text-gray-400 mt-1 uppercase tracking-widest">
                            Crédit : #{{ $creditPayment->credit->credit_number }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('credit-payments.show', $creditPayment) }}"
                    class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm">
                    Annuler
                </a>
            </div>

            {{-- Form Content --}}
            <div class="p-8 lg:p-10">
                <form action="{{ route('credit-payments.update', $creditPayment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Montant
                                Transaction (XAF)</label>
                            <div class="relative">
                                <input type="number" name="amount" required step="0.01"
                                    value="{{ $creditPayment->amount }}"
                                    class="w-full h-14 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold text-xl transition-all text-center">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Date
                                    Valeur</label>
                                <input type="date" name="payment_date" required
                                    value="{{ $creditPayment->payment_date ? $creditPayment->payment_date->format('Y-m-d') : ($creditPayment->date_echeance ? $creditPayment->date_echeance->format('Y-m-d') : date('Y-m-d')) }}"
                                    class="w-full h-14 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all">
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Statut
                                    Validation</label>
                                <select name="status"
                                    class="w-full h-14 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all appearance-none cursor-pointer">
                                    <option value="pending" {{ $creditPayment->status === 'pending' ? 'selected' : '' }}>⏳
                                        En attente</option>
                                    <option value="partially_paid"
                                        {{ $creditPayment->status === 'partially_paid' ? 'selected' : '' }}>🌗 Partiel
                                    </option>
                                    <option value="paid" {{ $creditPayment->status === 'paid' ? 'selected' : '' }}>✅
                                        Validé / Payé</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2" x-data="{ selectedPayment: '{{ $creditPayment->payment_method ?? 'cash' }}' }">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Mode
                                de Paiement</label>
                            <div class="grid grid-cols-3 gap-4">
                                <!-- Cash Card -->
                                <label
                                    class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-blue-500 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 transition-all group">
                                    <input type="radio" name="payment_method" value="cash"
                                        @click="selectedPayment = 'cash'"
                                        {{ ($creditPayment->payment_method ?? 'cash') === 'cash' ? 'checked' : '' }}
                                        class="sr-only">
                                    <span class="text-2xl mb-1">💵</span>
                                    <span
                                        class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-blue-600">Espèces</span>
                                </label>

                                <!-- Orange Money Card -->
                                <label
                                    class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-orange-500 has-[:checked]:border-orange-600 has-[:checked]:bg-orange-50 transition-all group">
                                    <input type="radio" name="payment_method" value="orange_money"
                                        @click="selectedPayment = 'orange_money'"
                                        {{ ($creditPayment->payment_method ?? '') === 'orange_money' ? 'checked' : '' }}
                                        class="sr-only">
                                    <img src="{{ asset('assets/logo_orange.png') }}" alt="Orange Money"
                                        class="h-8 w-auto object-contain mb-1" />
                                    <span
                                        class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-orange-600">ORANGE</span>
                                </label>

                                <!-- MTN MoMo Card -->
                                <label
                                    class="relative flex flex-col items-center p-4 border border-gray-100 bg-gray-50 rounded-xl cursor-pointer hover:bg-white hover:border-yellow-500 has-[:checked]:border-yellow-600 has-[:checked]:bg-yellow-50 transition-all group">
                                    <input type="radio" name="payment_method" value="mtn_momo"
                                        @click="selectedPayment = 'mtn_momo'"
                                        {{ ($creditPayment->payment_method ?? '') === 'mtn_momo' ? 'checked' : '' }}
                                        class="sr-only">
                                    <img src="{{ asset('assets/Mtn-logo-svg.svg') }}" alt="MTN Mobile Money"
                                        class="h-8 w-auto object-contain mb-1" />
                                    <span
                                        class="text-[9px] font-bold uppercase tracking-widest text-gray-500 group-has-[:checked]:text-yellow-600">MTN</span>
                                </label>
                            </div>

                            <!-- Conditional Mobile Transaction ID field -->
                            <div x-show="selectedPayment === 'orange_money' || selectedPayment === 'mtn_momo'" x-transition
                                class="mt-4">
                                <label for="mobile_transaction_id_edit"
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">
                                    Référence Transaction Mobile
                                </label>
                                <input type="text" id="mobile_transaction_id_edit" name="mobile_transaction_id"
                                    value="{{ $creditPayment->mobile_transaction_id ?? '' }}"
                                    placeholder="Ex: OM123456789 ou MM987654321"
                                    class="mt-1 w-full h-12 px-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-bold transition-all" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Notes &
                                Observations</label>
                            <textarea name="notes" rows="4"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 font-medium transition-all"
                                placeholder="Détails sur la modification...">{{ $creditPayment->notes }}</textarea>
                        </div>

                        <div class="pt-6">
                            <button type="submit"
                                class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold text-base uppercase tracking-widest shadow-lg hover:bg-blue-700 transition-all transform active:scale-[0.98]">
                                Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
