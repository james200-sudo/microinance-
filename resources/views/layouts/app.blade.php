<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MicroFin') }} - {{ $title ?? 'Dashboard' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="flex flex-col min-h-screen bg-gray-50" x-data="{ sidebarOpen: localStorage.getItem('sidebarOpen') === 'true' || localStorage.getItem('sidebarOpen') === null }">

    <!-- Main layout wrapper -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('layouts.app-sidebar')

        <!-- Main content area with dynamic margin -->
        <div class="flex flex-col flex-1 overflow-hidden transition-all duration-300"
            :style="'margin-left: ' + (sidebarOpen ? '280px' : '72px')" x-init="window.addEventListener('storage', (e) => {
                if (e.key === 'sidebarOpen') {
                    sidebarOpen = e.newValue === 'true';
                }
            });
            $watch('sidebarOpen', value => localStorage.setItem('sidebarOpen', value));">
            <!-- Top header with Glassmorphism -->
            <div
                class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 backdrop-blur-xl bg-white/80 border-b border-gray-200/50 px-4 shadow-lg sm:gap-x-6 sm:px-6 lg:px-8">
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" type="button"
                    class="-m-2.5 p-2.5 text-gray-700 hover:text-blue-600 lg:hidden transition-colors">
                    <span class="sr-only">Ouvrir la sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <!-- Separator -->
                <div class="h-6 w-px bg-gradient-to-b from-transparent via-gray-300 to-transparent lg:hidden"
                    aria-hidden="true"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <!-- Global Search Bar with Modern Design -->
                    <form class="relative flex flex-1 items-center max-w-2xl" action="{{ route('dashboard') }}"
                        method="GET">
                        <label for="search-field" class="sr-only">Recherche globale</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input id="search-field"
                                class="block w-full pl-10 pr-3 py-2 border-0 rounded-xl bg-gray-100/50 text-gray-900 placeholder:text-gray-400 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all sm:text-sm"
                                placeholder="Rechercher clients, comptes, transactions..." type="search" name="search"
                                autocomplete="off">
                        </div>

                        <!-- Search Results Dropdown -->
                        <div id="search-results"
                            class="hidden absolute top-full left-0 right-0 mt-2 bg-white/95 backdrop-blur-xl rounded-xl shadow-2xl border border-gray-200/50 max-h-96 overflow-y-auto z-50">
                            <!-- Results will be populated via JavaScript -->
                        </div>
                    </form>

                    <!-- Page Title -->
                    <div class="hidden lg:flex items-center">
                        @hasSection('header')
                            @yield('header')
                        @else
                            @if (isset($header))
                                {{ $header }}
                            @endif
                        @endif
                    </div>

                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Notifications Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" type="button"
                                class="relative p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all">
                                <span class="sr-only">Notifications</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                                @if (auth()->user()->unreadNotifications->count() > 0)
                                    <span class="absolute top-1 right-1 flex h-2.5 w-2.5">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                                    </span>
                                @endif
                            </button>

                            <!-- Dropdown menu -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                                style="display: none;">
                                <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
                                    <p class="text-sm font-semibold text-gray-900">Notifications</p>
                                    @if (auth()->user()->unreadNotifications->count() > 0)
                                        <span
                                            class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ auth()->user()->unreadNotifications->count() }}
                                            nouvelles</span>
                                    @endif
                                </div>
                                <div class="py-1 max-h-96 overflow-y-auto">
                                    @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                        <a href="{{ route('notifications.index') }}"
                                            class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 pt-0.5">
                                                    <div
                                                        class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                                        <svg class="h-4 w-4" fill="none" class="w-6 h-6"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-3 w-0 flex-1">
                                                    <p class="text-sm font-medium text-gray-900">
                                                        {{ $notification->data['title'] ?? 'Notification' }}</p>
                                                    <p class="mt-1 text-xs text-gray-500 truncate">
                                                        {{ $notification->data['message'] ?? 'Voir les détails' }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-6 text-center text-gray-500">
                                            <p class="text-sm">Aucune nouvelle notification</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="border-t border-gray-100 bg-gray-50 px-4 py-2">
                                    <a href="{{ route('notifications.index') }}"
                                        class="block text-center text-xs font-bold text-blue-600 hover:text-blue-800 uppercase tracking-widest">
                                        Voir toutes les notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Date with Icon -->
                        <div
                            class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-sm font-medium text-gray-700">{{ now()->format('d M Y') }}</span>
                        </div>

                        <!-- Separator -->
                        <div class="hidden lg:block lg:h-6 lg:w-px bg-gradient-to-b from-transparent via-gray-300 to-transparent"
                            aria-hidden="true"></div>

                        <!-- Profile button with modern design -->
                        <div class="relative">
                            <button id="profile-button" type="button"
                                class="-m-1.5 flex items-center p-1.5 hover:bg-gray-100 rounded-xl transition-all group">
                                <span class="sr-only">Menu utilisateur</span>
                                <div class="relative">
                                    <div
                                        class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full blur opacity-25 group-hover:opacity-75 transition duration-300">
                                    </div>
                                    <div
                                        class="relative h-9 w-9 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-lg">
                                        <span class="text-sm font-bold text-white">
                                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                        </span>
                                    </div>
                                </div>
                                <span class="hidden lg:flex lg:items-center">
                                    <span
                                        class="ml-3 text-sm font-semibold text-gray-900">{{ Auth::user()->name ?? 'User' }}</span>
                                    <svg class="ml-2 h-5 w-5 text-gray-400 group-hover:text-gray-600 transition-colors"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>

                            <div id="profile-menu"
                                class="absolute right-0 z-10 mt-2.5 w-56 origin-top-right rounded-xl bg-white/95 backdrop-blur-xl py-2 shadow-2xl ring-1 ring-gray-900/5 border border-gray-200/50 hidden">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ Auth::user()->email }}</p>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-2">
                                        {{ ucfirst(Auth::user()->role ?? 'Guest') }}
                                    </span>
                                </div>
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <svg class="h-4 w-4 mr-3 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                    Mon Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left flex items-center px-4 py-2 text-sm text-red-700 hover:bg-red-50 transition-colors">
                                        <svg class="h-4 w-4 mr-3 text-red-500" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                        </svg>
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto py-6 bg-gradient-to-br from-blue-50 to-indigo-50">
                <div class="px-4 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-6 fade-in">
                            <div class="rounded-md bg-green-50 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.236 4.53L7.53 10.53a.75.75 0 00-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 fade-in">
                            <div class="rounded-md bg-red-50 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        // Global Search Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-field');
            const searchResults = document.getElementById('search-results');
            let searchTimeout;

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const query = e.target.value.trim();

                    // Clear previous timeout
                    clearTimeout(searchTimeout);

                    if (query.length < 2) {
                        searchResults.classList.add('hidden');
                        return;
                    }

                    // Debounce search (wait 300ms after user stops typing)
                    searchTimeout = setTimeout(() => {
                        performSearch(query);
                    }, 300);
                });

                // Close search results when clicking outside
                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.classList.add('hidden');
                    }
                });
            }

            function performSearch(query) {
                // Show loading state
                searchResults.innerHTML = `
                    <div class="p-4 text-center text-gray-500">
                        <svg class="animate-spin h-5 w-5 mx-auto text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-2 text-sm">Recherche en cours...</p>
                    </div>
                `;
                searchResults.classList.remove('hidden');

                // Perform AJAX search
                fetch(`/api/search?q=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        displayResults(data);
                    })
                    .catch(error => {
                        searchResults.innerHTML = `
                        <div class="p-4 text-center text-red-500">
                            <p class="text-sm">Erreur lors de la recherche</p>
                        </div>
                    `;
                    });
            }

            function displayResults(data) {
                if (!data.clients?.length && !data.accounts?.length && !data.transactions?.length) {
                    searchResults.innerHTML = `
                        <div class="p-4 text-center text-gray-500">
                            <svg class="h-12 w-12 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="mt-2 text-sm">Aucun résultat trouvé</p>
                        </div>
                    `;
                    return;
                }

                let html = '<div class="py-2">';

                // Clients Section
                if (data.clients?.length) {
                    html += `
                        <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50">Clients</div>
                        <div class="divide-y divide-gray-100">
                    `;
                    data.clients.forEach(client => {
                        html += `
                            <a href="/clients/${client.id}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                                    ${client.first_name[0]}${client.last_name[0]}
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-medium text-gray-900">${client.full_name}</p>
                                    <p class="text-xs text-gray-500">${client.phone || 'N/A'}</p>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                }

                // Accounts Section
                if (data.accounts?.length) {
                    html += `
                        <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50 mt-2">Comptes</div>
                        <div class="divide-y divide-gray-100">
                    `;
                    data.accounts.forEach(account => {
                        html += `
                            <a href="/accounts/${account.id}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-medium text-gray-900">${account.account_number}</p>
                                    <p class="text-xs text-gray-500">${account.client_name} • ${new Intl.NumberFormat('fr-FR').format(account.balance)} XAF</p>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                }

                // Transactions Section
                if (data.transactions?.length) {
                    html += `
                        <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50 mt-2">Transactions</div>
                        <div class="divide-y divide-gray-100">
                    `;
                    data.transactions.forEach(transaction => {
                        const typeColors = {
                            'depot': 'text-green-600 bg-green-50',
                            'retrait': 'text-red-600 bg-red-50',
                            'transfert': 'text-blue-600 bg-blue-50'
                        };
                        const colorClass = typeColors[transaction.transaction_type] ||
                            'text-gray-600 bg-gray-50';

                        html += `
                            <a href="/transactions/${transaction.id}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-gray-900">${transaction.transaction_number}</p>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${colorClass}">
                                            ${transaction.transaction_type}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">${new Intl.NumberFormat('fr-FR').format(transaction.amount)} XAF • ${transaction.date}</p>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                }

                html += '</div>';
                searchResults.innerHTML = html;
            }
        });

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (mobileMenuButton && sidebar) {
            mobileMenuButton.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                if (sidebarOverlay) {
                    sidebarOverlay.classList.toggle('hidden');
                }
            });

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                });
            }
        }

        // Profile menu toggle
        const profileButton = document.getElementById('profile-button');
        const profileMenu = document.getElementById('profile-menu');

        if (profileButton && profileMenu) {
            profileButton.addEventListener('click', () => {
                profileMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!profileButton.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });
        }
    </script>
</body>

</html>
