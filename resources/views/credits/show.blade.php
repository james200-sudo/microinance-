@extends('layouts.app')

@section('title', 'Détail Crédit - ' . $credit->credit_number)

@section('header')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-extrabold text-3xl text-gray-900 leading-tight">
                Détail du Crédit
            </h2>
            <p class="text-gray-500 mt-1 font-medium italic">Dossier N° {{ $credit->credit_number }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('credits.index') }}"
                class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 rounded-xl font-bold text-sm text-gray-700 shadow-sm hover:bg-gray-50 hover:shadow-md transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste
            </a>
            <a href="{{ route('credits.pdf', $credit) }}"
                class="inline-flex items-center px-4 py-2.5 bg-rose-50 border border-rose-100 rounded-xl font-bold text-sm text-rose-600 shadow-sm hover:bg-rose-100 transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                    </path>
                </svg>
                Télécharger PDF
            </a>
            {{-- <a href="{{ route('credits.export-detail', $credit) }}"
                class="inline-flex items-center px-4 py-2.5 bg-blue-50 border border-blue-100 rounded-xl font-bold text-sm text-blue-600 shadow-sm hover:bg-blue-100 transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Exporter Dossier
            </a> --}}
            {{-- @if (in_array($credit->status, ['active', 'disbursed']))
                <a href="{{ route('credits.rembourser.create', $credit) }}"
                    class="inline-flex items-center px-5 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-bold text-sm text-white shadow-sm hover:bg-emerald-700 hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                    <span class="mr-2">💸</span>
                    Effectuer un Paiement
                </a>
            @endif --}}
        </div>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informations Crédit Card -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800">Informations Générales</h3>
                        @php
                            $statusClasses = [
                                'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'approved' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'disbursed' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                'completed' => 'bg-slate-100 text-slate-600 border-slate-200',
                                'defaulted' => 'bg-rose-100 text-rose-700 border-rose-200',
                                'rejected' => 'bg-red-100 text-red-700 border-red-200',
                            ];
                            $labelClasses = [
                                'active' => 'Actif',
                                'pending' => 'En attente',
                                'approved' => 'Approuvé',
                                'disbursed' => 'Décaissé',
                                'completed' => 'Remboursé',
                                'defaulted' => 'En défaut',
                                'rejected' => 'Rejeté',
                            ];
                            $cClass = $statusClasses[$credit->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                            $cLabel = $labelClasses[$credit->status] ?? ucfirst($credit->status);
                        @endphp
                        <span
                            class="px-3 py-1 rounded text-[10px] font-bold uppercase tracking-widest border {{ $cClass }}">
                            {{ $cLabel }}
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Client /
                                    Emprunteur</label>
                                <a href="{{ route('clients.show', $credit->client) }}"
                                    class="text-lg font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                    {{ $credit->client->full_name }}
                                </a>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Montant
                                    Approuvé</label>
                                <p class="text-2xl font-bold text-gray-900">
                                    {{ number_format($credit->amount, 0, ',', ' ') }} <span
                                        class="text-sm font-bold text-gray-400">XAF</span></p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Taux /
                                    Durée</label>
                                <p class="text-lg font-bold text-gray-800">{{ $credit->interest_rate }}% <span
                                        class="text-gray-300 mx-2">|</span> {{ $credit->duration_months }} mois</p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">But du
                                    Crédit</label>
                                <p class="text-sm text-gray-600 font-bold italic">{{ $credit->purpose ?? 'Non spécifié' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-wrap gap-4">
                        @role('admin|directeur|agent_credit')
                            @if ($credit->status === 'pending')
                                <form method="POST" action="{{ route('credits.approuver', $credit) }}"
                                    class="flex items-center gap-3">
                                    @csrf
                                    <select name="method"
                                        class="text-sm font-bold rounded-lg border-gray-300 focus:ring-blue-500 shadow-sm bg-white py-2">
                                        <option value="annuity">Annuités Constantes</option>
                                        <option value="flat">Taux Fixe</option>
                                    </select>
                                    <input type="hidden" name="montant_approuve" value="{{ $credit->amount }}">
                                    <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white font-bold rounded-lg shadow hover:bg-blue-700 transition-all text-sm">
                                        ✓ Approuver
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('credits.rejeter', $credit) }}">
                                    @csrf
                                    <input type="hidden" name="raison_rejet" value="Rejet par l'administration">
                                    <button type="submit"
                                        class="px-4 py-2 bg-rose-50 text-rose-600 font-bold rounded-lg border border-rose-100 hover:bg-rose-600 hover:text-white transition-all text-sm">
                                        ✕ Rejeter
                                    </button>
                                </form>
                            @endif

                            @if ($credit->status === 'approved')
                                <form method="POST" action="{{ route('credits.verser', $credit) }}">
                                    @csrf
                                    <input type="hidden" name="montant" value="{{ $credit->amount }}">
                                    <button type="submit"
                                        class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg shadow-lg hover:bg-blue-700 transition-all flex items-center gap-2">
                                        <span>💰 Décaisser les Fonds</span>
                                    </button>
                                </form>
                            @endif
                        @endrole

                        @if (in_array($credit->status, ['active', 'disbursed']))
                            <a href="{{ route('credits.rembourser.create', $credit) }}"
                                class="px-6 py-2.5 bg-emerald-600 text-white font-bold rounded-lg shadow-lg hover:bg-emerald-700 transition-all flex items-center gap-2">
                                💸 Nouvel Encaissement
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Echéancier Card -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-800">Programme des Échéances</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200" id="scheduleTable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                        N°</th>
                                    <th
                                        class="px-6 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                        Date Prévue</th>
                                    <th
                                        class="px-6 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                        Montant</th>
                                    <th
                                        class="px-6 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                        Statut</th>
                                    <th
                                        class="px-6 py-3 text-right text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($schedule as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-400">
                                            #{{ $item->numero_echeance }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                            {{ $item->date_echeance->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                            {{ number_format($item->amount, 0) }} <span
                                                class="text-[9px] text-gray-400">XAF</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $sClass = match ($item->status) {
                                                    'paid' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                    'partially_paid' => 'bg-amber-100 text-amber-700 border-amber-200',
                                                    default => 'bg-slate-100 text-slate-500 border-slate-200',
                                                };
                                                $sLabel = match ($item->status) {
                                                    'paid' => 'Payé',
                                                    'partially_paid' => 'Partiel',
                                                    default => 'En attente',
                                                };
                                            @endphp
                                            <span
                                                class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest border {{ $sClass }}">
                                                {{ $sLabel }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            @if ($item->status !== 'paid' && in_array($credit->status, ['disbursed', 'active']))
                                                <a href="{{ route('credits.rembourser.create', ['credit' => $credit->id, 'installment_id' => $item->id]) }}"
                                                    class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                                    💸 Payer
                                                </a>
                                            @else
                                                <span class="text-gray-300 text-xs">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 font-bold italic">
                                            Aucun échéancier disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Resume Financier Card -->
            <div class="space-y-6">
                <div class="bg-gray-900 rounded-xl shadow-lg p-6 text-white overflow-hidden relative group">
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                        <span class="p-2 bg-blue-600/20 rounded-lg text-blue-400">📊</span>
                        Suivi Financier
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Total à
                                Rembourser</span>
                            <p class="text-2xl font-bold text-white">{{ number_format($credit->total_to_repay, 0) }} <span
                                    class="text-xs font-bold opacity-40">XAF</span></p>
                        </div>

                        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
                            <div class="flex justify-between items-end mb-3">
                                <div>
                                    <span
                                        class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest block">Déjà
                                        Remboursé</span>
                                    <span
                                        class="text-lg font-bold text-emerald-400">{{ number_format($credit->amount_paid, 0) }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] font-bold text-rose-400 uppercase tracking-widest block">Solde
                                        Restant</span>
                                    <span
                                        class="text-lg font-bold text-rose-400">{{ number_format($credit->balance_remaining, 0) }}</span>
                                </div>
                            </div>

                            <div class="w-full bg-white/10 rounded-full h-2 mb-1 overflow-hidden">
                                @php $progress = $credit->total_to_repay > 0 ? min(100, ($credit->amount_paid / $credit->total_to_repay) * 100) : 0; @endphp
                                <div class="bg-blue-500 h-full rounded-full transition-all duration-1000"
                                    style="width: {{ $progress }}%"></div>
                            </div>
                            <p class="text-[10px] text-right text-gray-500 font-bold uppercase tracking-tighter">
                                {{ round($progress, 1) }}% complété</p>
                        </div>

                        @role('admin|directeur')
                            @if (in_array($credit->status, ['active', 'disbursed', 'completed']))
                                <form method="POST" action="{{ route('credits.toggle-status', $credit) }}"
                                    class="pt-4 border-t border-white/10">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 bg-white/10 hover:bg-blue-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-lg transition-all">
                                        {{ $credit->status === 'completed' ? '🔄 Réactiver le Dossier' : '🔒 Clôturer le Dossier' }}
                                    </button>
                                </form>
                            @endif
                        @endrole
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 text-center">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Encaissements Totaux</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $realPayments->count() }}</p>
                    <p class="text-[10px] font-bold text-blue-600 uppercase mt-1 tracking-widest">Transactions validées</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des Paiements Réels Card -->
    @if ($realPayments->count() > 0)
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mb-8">
            <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/20">
                <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Détails des Encaissements</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Date</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Méthode</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Notes</th>
                            <th
                                class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Montant</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($realPayments as $payment)
                            <tr class="hover:bg-emerald-50/30 transition-all">
                                <td class="px-8 py-4 text-sm font-bold text-gray-900">
                                    {{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td class="px-8 py-4 text-[10px] font-black text-gray-600 uppercase tracking-tighter">
                                    {{ str_replace('_', ' ', $payment->payment_method) }}</td>
                                <td class="px-8 py-4 text-sm text-gray-500 italic">
                                    {{ $payment->notes ?? 'Enregistrement direct' }}</td>
                                <td class="px-8 py-4 text-right text-sm font-black text-emerald-600">
                                    {{ number_format($payment->amount, 0) }} <span
                                        class="text-[9px] opacity-40">XAF</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
@endsection
