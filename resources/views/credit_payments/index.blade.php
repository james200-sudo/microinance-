@extends('layouts.app')

@section('title', 'Historique des Paiements')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Historique des Paiements
            </h2>
            <p class="text-gray-600 mt-1">Suivi des remboursements et échéances</p>
        </div>
        <a href="{{ route('credits.rembourser.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150">
            Nouveau Remboursement
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Search and Filters -->
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row gap-6 justify-between items-center bg-gray-50">
            <div class="relative w-full sm:w-96 group">
                <input type="text" id="tableSearch"
                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-400 transition-all shadow-sm"
                    placeholder="Rechercher par référence, dossier ou client...">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
                <span class="text-sm font-bold text-blue-700">{{ $payments->total() }}</span>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">Transactions</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="mainTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(0)">
                            Date <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(1)">
                            Crédit <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(2)">
                            Client <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(3)">
                            Montant <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Méthode
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(5)">
                            Statut <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 transition-all duration-200 group">
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 border-l-4 border-transparent group-hover:border-blue-500 transition-all">
                                {{ $payment->payment_date ? $payment->payment_date->format('d/m/Y') : ($payment->date_echeance ? $payment->date_echeance->format('d/m/Y') : '-') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                <a href="{{ route('credits.show', $payment->credit_id) }}"
                                    class="text-blue-600 hover:text-blue-800 transition-colors">
                                    {{ $payment->credit->credit_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="font-bold text-gray-900">{{ $payment->credit->client->full_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 italic">
                                {{ number_format($payment->amount, 0, ',', ' ') }} <span
                                    class="text-[9px] text-gray-400 font-bold uppercase">XAF</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span
                                    class="px-2 py-1 bg-gray-100 rounded text-[10px] font-bold uppercase tracking-widest text-gray-600 border border-gray-200">
                                    {{ $payment->type === 'installment' ? '💰 Échéance' : '💵 Remboursement' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $sClass = match ($payment->status) {
                                        'paid' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'partially_paid' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        default => 'bg-slate-100 text-slate-500 border-slate-200',
                                    };
                                    $sLabel = match ($payment->status) {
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
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('credit-payments.receipt', $payment) }}" target="_blank"
                                        class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-gray-600 hover:text-white transition-all transform hover:scale-105 shadow-sm"
                                        title="Imprimer Reçu">
                                        🖨️
                                    </a>
                                    <a href="{{ route('credit-payments.edit', $payment) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-700 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-amber-500 hover:text-white transition-all transform hover:scale-105 shadow-sm">
                                        Modifier
                                    </a>
                                    <a href="{{ route('credit-payments.show', $payment) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-blue-600 hover:text-white transition-all transform hover:scale-105 shadow-sm">
                                        Voir
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <span class="text-4xl mb-4">💳</span>
                                    <span class="text-lg font-bold text-gray-900">Aucun encaissement</span>
                                    <p class="text-sm mt-1 uppercase tracking-widest font-bold">Historique vide</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            document.getElementById('tableSearch').addEventListener('keyup', function() {
                var filter = this.value.toUpperCase();
                var tr = document.getElementById("mainTable").getElementsByTagName("tr");

                for (var i = 1; i < tr.length; i++) {
                    var found = false;
                    var tds = tr[i].getElementsByTagName("td");
                    for (var j = 0; j < tds.length; j++) {
                        if (tds[j]) {
                            var txtValue = tds[j].textContent || tds[j].innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    tr[i].style.display = found ? "" : "none";
                }
            });

            function sortTable(n) {
                var table = document.getElementById("mainTable");
                var rows = Array.from(table.rows).slice(1);
                var dir = table.getAttribute('data-sort-dir') === 'asc' ? 'desc' : 'asc';
                table.setAttribute('data-sort-dir', dir);

                rows.sort(function(a, b) {
                    var x = a.getElementsByTagName("td")[n].textContent.trim().toLowerCase();
                    var y = b.getElementsByTagName("td")[n].textContent.trim().toLowerCase();

                    // Numeric sort if applicable
                    var xNum = parseFloat(x.replace(/[^0-9.-]+/g, ""));
                    var yNum = parseFloat(y.replace(/[^0-9.-]+/g, ""));

                    if (!isNaN(xNum) && !isNaN(yNum)) {
                        return dir === 'asc' ? xNum - yNum : yNum - xNum;
                    }

                    return dir === 'asc' ? x.localeCompare(y) : y.localeCompare(x);
                });

                rows.forEach(row => table.tBodies[0].appendChild(row));
            }
        </script>
    @endpush
@endsection
