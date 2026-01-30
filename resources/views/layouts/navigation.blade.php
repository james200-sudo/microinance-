<div x-data="{
    sidebarOpen: localStorage.getItem('sidebarOpen') === 'true' || localStorage.getItem('sidebarOpen') === null,
    init() {
        this.$watch('sidebarOpen', value => localStorage.setItem('sidebarOpen', value));
        // Auto-collapse on mobile
        if (window.innerWidth < 768) {
            this.sidebarOpen = false;
        }
    }
}" class="relative">
    <!-- Sidebar with Claude AI inspired design -->
    <aside :class="sidebarOpen ? 'w-[280px]' : 'w-[72px]'"
        class="fixed left-0 top-0 h-screen transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-2xl overflow-hidden z-50"
        style="background: linear-gradient(180deg, #1a1a1a 0%, #0a0a0a 100%); border-right: 1px solid rgba(255,255,255,0.1);">

        <div class="flex flex-col h-full">
            <!-- Logo/Branding Section -->
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="flex items-center" :class="sidebarOpen ? 'justify-start' : 'justify-center w-full'">
                    <!-- Logo Icon -->
                    <div class="relative group">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-xl blur-sm opacity-30 group-hover:opacity-60 transition duration-300">
                        </div>
                        <div
                            class="relative w-10 h-10 bg-gradient-to-br from-blue-500 via-purple-600 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <!-- Brand Name (only when expanded) -->
                    <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200 delay-100"
                        x-transition:enter-start="opacity-0 transform -translate-x-2"
                        x-transition:enter-end="opacity-100 transform translate-x-0" class="ml-3">
                        <h1 class="text-lg font-bold text-white tracking-tight"> La Fourmilière</h1>
                        <p class="text-xs text-gray-400 mt-0.5">Gestion Moderne</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="nav-item group {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                    :title="!sidebarOpen ? 'Dashboard' : ''">
                    <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        <span x-show="sidebarOpen" x-transition
                            class="ml-3 text-sm font-medium whitespace-nowrap">Dashboard</span>
                    </div>
                    <!-- Tooltip for collapsed state -->
                    <div x-show="!sidebarOpen" class="tooltip">Dashboard</div>
                </a>

                @if (auth()->user()->role === 'admin' || auth()->user()->role === 'directeur')
                    <!-- Clients -->
                    <a href="{{ route('clients.index') }}"
                        class="nav-item group {{ request()->routeIs('clients.*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Clients' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Clients</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Clients</div>
                    </a>

                    <!-- Comptes -->
                    <a href="{{ route('accounts.index') }}"
                        class="nav-item group {{ request()->routeIs('accounts.*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Comptes' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Comptes</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Comptes</div>
                    </a>

                    <!-- Transactions -->
                    <a href="{{ route('transactions.index') }}"
                        class="nav-item group {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Transactions' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Transactions</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Transactions</div>
                    </a>

                    <!-- Crédits -->
                    <a href="{{ route('credits.index') }}"
                        class="nav-item group {{ request()->routeIs('credits.*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Crédits' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Crédits</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Crédits</div>
                    </a>

                    <!-- Rapports -->
                    <a href="{{ route('reports.index') }}"
                        class="nav-item group {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Rapports' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Rapports</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Rapports</div>
                    </a>
                @endif

                @if (auth()->user()->role === 'client')
                    <!-- Client Menu Items -->
                    {{-- <a href="{{ route('client.dashboard') }}"
                        class="nav-item group {{ request()->routeIs('client.dashboard') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Mon Espace</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mon Espace</div>
                    </a> --}}

                    <a href="{{ route('client.accounts') }}"
                        class="nav-item group {{ request()->routeIs('client.accounts') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Mes Comptes</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mes Comptes</div>
                    </a>

                    <a href="{{ route('client.history') }}"
                        class="nav-item group {{ request()->routeIs('client.history') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Historique</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Historique</div>
                    </a>

                    <a href="{{ route('client.credits') }}"
                        class="nav-item group {{ request()->routeIs('client.credits*') ? 'active' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Mes Crédits</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mes Crédits</div>
                    </a>
                @endif
            </nav>

            <!-- User Section -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
                    <div class="flex items-center min-w-0" :class="sidebarOpen ? 'flex-1' : ''">
                        <div class="relative">
                            <div
                                class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 via-purple-600 to-pink-600 flex items-center justify-center text-white font-bold text-sm shadow-lg">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div
                                class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 rounded-full border-2 border-[#1a1a1a]">
                            </div>
                        </div>
                        <div x-show="sidebarOpen" x-transition class="ml-3 flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toggle Button (at bottom) -->
            <div class="p-3 border-t border-white/10">
                <button @click="sidebarOpen = !sidebarOpen"
                    class="w-full flex items-center justify-center py-2 rounded-lg bg-white/5 hover:bg-white/10 transition-all group">
                    <svg :class="sidebarOpen ? 'rotate-0' : 'rotate-180'"
                        class="w-5 h-5 text-gray-400 group-hover:text-white transition-all duration-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                    <span x-show="sidebarOpen" x-transition
                        class="ml-2 text-sm text-gray-400 group-hover:text-white">Réduire</span>
                </button>
            </div>
        </div>
    </aside>
</div>

<style>
    /* Custom scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Navigation items */
    .nav-item {
        @apply relative flex items-center h-10 rounded-lg text-gray-400 transition-all duration-200 cursor-pointer;
    }

    .nav-item:hover {
        @apply bg-white/5 text-white;
    }

    .nav-item.active {
        @apply bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }

    .nav-item.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 60%;
        background: linear-gradient(180deg, #3b82f6 0%, #8b5cf6 100%);
        border-radius: 0 2px 2px 0;
    }

    /* Tooltips for collapsed state */
    .tooltip {
        @apply absolute left-full ml-6 px-3 py-1.5 bg-gray-900 text-white text-xs rounded-lg opacity-0 pointer-events-none whitespace-nowrap transition-opacity duration-200 z-50;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
    }

    .nav-item:hover .tooltip {
        @apply opacity-100;
    }
</style>
