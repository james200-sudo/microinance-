@extends('layouts.app')

@section('title', 'Gestion des Crédits')

@section('header')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-extrabold text-3xl text-gray-900 leading-tight">
                Gestion des Crédits
            </h2>
            <p class="text-gray-500 mt-1 font-medium italic">Suivi des dossiers et encaissements</p>
        </div>
        <a href="{{ route('credits.create') }}"
            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-xl font-bold text-sm uppercase tracking-widest shadow-lg hover:shadow-blue-200 hover:scale-[1.02] transition-all duration-200">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            Nouveau Dossier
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
                    placeholder="Rechercher un dossier, client ou montant...">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
                <span class="text-sm font-bold text-blue-700">{{ $credits->total() }}</span>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">Dossiers Actifs</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="mainTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(0)">
                            N° Dossier <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(1)">
                            Client <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(2)">
                            Montant <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Taux / Durée
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(5)">
                            Statut <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(6)">
                            Date <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($credits as $credit)
                        <tr class="hover:bg-gray-50 transition-all duration-200 group">
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 border-l-4 border-transparent group-hover:border-blue-500 transition-all">
                                {{ $credit->credit_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div
                                        class="h-9 w-9 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 font-bold text-xs mr-3 shadow-sm border border-blue-200">
                                        {{ substr($credit->client->first_name, 0, 1) }}{{ substr($credit->client->last_name, 0, 1) }}
                                    </div>
                                    <div class="font-bold text-gray-900">{{ $credit->client->full_name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                {{ number_format($credit->amount, 0, ',', ' ') }} <span
                                    class="text-[9px] text-gray-400 uppercase font-bold">XAF</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-600">
                                {{ $credit->interest_rate }}% <span class="text-gray-300 mx-1">/</span>
                                {{ $credit->duration_months }}m
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'approved' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'disbursed' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                        'repaid' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        'defaulted' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                    ];
                                    $labelClasses = [
                                        'active' => 'Actif',
                                        'pending' => 'En attente',
                                        'approved' => 'Approuvé',
                                        'disbursed' => 'Décaissé',
                                        'repaid' => 'Remboursé',
                                        'defaulted' => 'En défaut',
                                        'rejected' => 'Rejeté',
                                    ];
                                    $cClass =
                                        $statusClasses[$credit->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                                    $cLabel = $labelClasses[$credit->status] ?? ucfirst($credit->status);
                                @endphp
                                <span
                                    class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest border {{ $cClass }}">
                                    {{ $cLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-400">
                                {{ $credit->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('credits.show', $credit) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-blue-600 hover:text-white transition-all transform hover:scale-105 shadow-sm">
                                        Voir Dossier
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <span class="text-4xl mb-4">📂</span>
                                    <span class="text-lg font-bold text-gray-900">Aucun dossier trouvé</span>
                                    <p class="text-sm mt-1">Commencez par enregistrer une nouvelle demande.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($credits->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $credits->links() }}
            </div>
        @endif
    </div>

    @if ($credits->hasPages())
        <div class="px-8 py-6 border-t border-gray-100 bg-gray-50/50">
            {{ $credits->links() }}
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
