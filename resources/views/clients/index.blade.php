@extends('layouts.app')

@section('title', 'Gestion des Clients')

@section('header')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-extrabold text-3xl text-gray-900 leading-tight">
                Gestion des Clients
            </h2>
            <p class="text-gray-500 mt-1 font-medium">Administrez vos membres et clients en toute simplicité</p>
        </div>
        <a href="{{ route('clients.create') }}"
            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:shadow-blue-300 hover:scale-[1.02] transition-all transform duration-200">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Nouveau Client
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
                    placeholder="Rechercher un client, un compte ou un téléphone...">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
                <span class="text-sm font-bold text-blue-700">{{ $clients->total() }}</span>
                <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Clients enregistrés</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="mainTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(0)">
                            Compte <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(1)">
                            Nom Complet <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(2)">
                            Téléphone <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Activité
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(4)">
                            Statut <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest cursor-pointer group"
                            onclick="sortTable(5)">
                            Adhésion <span class="opacity-0 group-hover:opacity-100 transition-opacity">↕</span>
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($clients as $client)
                        <tr class="hover:bg-gray-50 transition-all duration-200 group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                <span
                                    class="px-2 py-1 bg-gray-100 rounded-md text-gray-600">{{ $client->numero_compte }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="relative">
                                        <div
                                            class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-md transform group-hover:scale-110 transition-transform">
                                            {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('clients.show', $client) }}"
                                            class="text-sm font-bold text-gray-900 hover:text-blue-600 transition-colors">
                                            {{ $client->first_name }} {{ $client->last_name }}
                                        </a>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-tight font-bold">Client
                                            Membre</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                {{ $client->phone }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                {{ $client->activity_type ?? 'Non défini' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $client->is_active ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200' }}">
                                    {{ $client->is_active ? '● Actif' : '○ Inactif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                {{ $client->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('clients.show', $client) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg hover:bg-blue-600 hover:text-white transition-all transform hover:scale-105 shadow-sm">
                                        Voir
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 text-xs font-bold rounded-lg hover:bg-gray-900 hover:text-white transition-all transform hover:scale-105 shadow-sm">
                                        Modifier
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-xl font-bold text-gray-900">Aucun client trouvé</span>
                                    <p class="text-sm text-gray-500 mt-2 max-w-xs mx-auto font-medium">Nous n'avons trouvé
                                        aucun client correspondant à votre recherche. Essayez de créer un nouveau membre.
                                    </p>
                                    <a href="{{ route('clients.create') }}"
                                        class="mt-6 text-blue-600 font-bold hover:underline">Créer un client maintenant
                                        →</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clients->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $clients->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            document.getElementById('tableSearch').addEventListener('keyup', function() {
                var input, filter, table, tr, td, i, txtValue;
                input = document.getElementById("tableSearch");
                filter = input.value.toUpperCase();
                table = document.getElementById("mainTable");
                tr = table.getElementsByTagName("tr");

                for (i = 1; i < tr.length; i++) {
                    var found = false;
                    tds = tr[i].getElementsByTagName("td");
                    for (var j = 0; j < tds.length; j++) {
                        td = tds[j];
                        if (td) {
                            txtValue = td.textContent || td.innerText;
                            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    if (found) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            });

            function sortTable(n) {
                var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
                table = document.getElementById("mainTable");
                switching = true;
                dir = "asc";
                while (switching) {
                    switching = false;
                    rows = table.rows;
                    for (i = 1; i < (rows.length - 1); i++) {
                        shouldSwitch = false;
                        x = rows[i].getElementsByTagName("TD")[n];
                        y = rows[i + 1].getElementsByTagName("TD")[n];
                        var xContent = x.textContent.toLowerCase();
                        var yContent = y.textContent.toLowerCase();
                        var xNum = parseFloat(xContent.replace(/[^0-9.-]+/g, ""));
                        var yNum = parseFloat(yContent.replace(/[^0-9.-]+/g, ""));
                        var cmpX = isNaN(xNum) ? xContent : xNum;
                        var cmpY = isNaN(yNum) ? yContent : yNum;
                        if (dir == "asc") {
                            if (cmpX > cmpY) {
                                shouldSwitch = true;
                                break;
                            }
                        } else if (dir == "desc") {
                            if (cmpX < cmpY) {
                                shouldSwitch = true;
                                break;
                            }
                        }
                    }
                    if (shouldSwitch) {
                        rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                        switching = true;
                        switchcount++;
                    } else {
                        if (switchcount == 0 && dir == "asc") {
                            dir = "desc";
                            switching = true;
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
