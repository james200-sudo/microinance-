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
    <!-- Sidebar with Claude AI inspired design - Synchronized with Dashboard Colors -->
    <aside :class="sidebarOpen ? 'w-[280px]' : 'w-[72px]'"
        class="fixed left-0 top-0 h-screen transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-2xl overflow-hidden z-50"
        style="background: linear-gradient(180deg, #020617 0%, #0f172a 100%); border-right: 1px solid rgba(255,255,255,0.1);">

        <div class="flex flex-col h-full">
            <!-- Logo Section -->
            <div class="h-20 flex items-center px-6 border-b border-white/5">
                <div class="flex items-center" :class="sidebarOpen ? 'justify-start' : 'justify-center w-full'">
                    <div class="relative group">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl blur-md opacity-40 group-hover:opacity-75 transition duration-500">
                        </div>
                        <div
                            class="relative w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center shadow-lg transform group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div x-show="sidebarOpen" x-transition class="ml-3">
                        <h1
                            class="text-lg font-bold text-white tracking-tight bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">
                                Fourmilière</h1>
                        <p class="text-[10px] uppercase tracking-widest text-blue-400/80 font-bold opacity-80">Portail
                            Pro</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-6 space-y-3 overflow-y-auto custom-scrollbar">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="nav-item group nav-blue {{ request()->routeIs('dashboard') ? 'active active-blue' : '' }}"
                    :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                    :title="!sidebarOpen ? 'Dashboard' : ''">
                    <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                        <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        <span x-show="sidebarOpen" x-transition
                            class="ml-3 text-sm font-medium whitespace-nowrap">Dashboard</span>
                    </div>
                    <div x-show="!sidebarOpen" class="tooltip">Dashboard</div>
                </a>

                @can('clients.view')
                    <!-- Clients -->
                    <a href="{{ route('clients.index') }}"
                        class="nav-item group nav-green {{ request()->routeIs('clients.*') ? 'active active-green' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Clients' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Clients</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Clients</div>
                    </a>
                @endcan

                @can('accounts.view')
                    <!-- Comptes -->
                    <a href="{{ route('accounts.index') }}"
                        class="nav-item group nav-indigo {{ request()->routeIs('accounts.*') ? 'active active-indigo' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Comptes' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Comptes</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Comptes</div>
                    </a>
                @endcan

                @can('transactions.view')
                    <!-- Transactions -->
                    <a href="{{ route('transactions.index') }}"
                        class="nav-item group nav-orange {{ request()->routeIs('transactions.*') ? 'active active-orange' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Transactions' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Transactions</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Transactions</div>
                    </a>
                @endcan

                @can('credits.view')
                    <!-- Crédits -->
                    <a href="{{ route('credits.index') }}"
                        class="nav-item group nav-purple {{ request()->routeIs('credits.*') ? 'active active-purple' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Crédits' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Crédits</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Crédits</div>
                    </a>

                    <!-- Paiements Crédits -->
                    <a href="{{ route('credit-payments.index') }}"
                        class="nav-item group nav-emerald {{ request()->routeIs('credit-payments.*') ? 'active active-emerald' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Paiements' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Paiements</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Paiements</div>
                    </a>
                @endcan

                @can('reports.view')
                    <!-- Rapports -->
                    <a href="{{ route('reports.index') }}"
                        class="nav-item group nav-cyan {{ request()->routeIs('reports.*') ? 'active active-cyan' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                        :title="!sidebarOpen ? 'Rapports' : ''">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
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
                @endcan

                @if (auth()->user()->can('users.view') || auth()->user()->can('roles.view'))
                    <div class="pt-4 pb-2 px-6" x-show="sidebarOpen">
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Administration
                        </p>
                    </div>

                    @can('users.view')
                        <!-- Utilisateurs -->
                        <a href="{{ route('users.index') }}"
                            class="nav-item group nav-indigo {{ request()->routeIs('users.*') ? 'active active-indigo' : '' }}"
                            :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                            <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                                <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                <span x-show="sidebarOpen" x-transition
                                    class="ml-3 text-sm font-medium whitespace-nowrap">Utilisateurs</span>
                            </div>
                            <div x-show="!sidebarOpen" class="tooltip">Utilisateurs</div>
                        </a>
                    @endcan

                    @can('roles.view')
                        <!-- Rôles & Accès -->
                        <a href="{{ route('roles.index') }}"
                            class="nav-item group nav-rose {{ request()->routeIs('roles.*') ? 'active active-rose' : '' }}"
                            :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                            <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                                <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                                <span x-show="sidebarOpen" x-transition
                                    class="ml-3 text-sm font-medium whitespace-nowrap">Rôles & Accès</span>
                            </div>
                            <div x-show="!sidebarOpen" class="tooltip">Rôles & Accès</div>
                        </a>
                    @endcan
                @endif

                @hasrole('client')
                    <!-- Mon Espace - BLUE -->
                    <a href="{{ route('client.dashboard') }}"
                        class="nav-item group nav-blue {{ request()->routeIs('client.dashboard') ? 'active active-blue' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm font-medium whitespace-nowrap">Mon
                                Espace</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mon Espace</div>
                    </a>

                    <!-- Mes Comptes - GREEN -->
                    <a href="{{ route('client.accounts') }}"
                        class="nav-item group nav-green {{ request()->routeIs('client.accounts') ? 'active active-green' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm font-medium whitespace-nowrap">Mes
                                Comptes</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mes Comptes</div>
                    </a>

                    <!-- Historique - ORANGE -->
                    <a href="{{ route('client.history') }}"
                        class="nav-item group nav-orange {{ request()->routeIs('client.history') ? 'active active-orange' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition
                                class="ml-3 text-sm font-medium whitespace-nowrap">Historique</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Historique</div>
                    </a>

                    <!-- Mes Crédits - PURPLE -->
                    <a href="{{ route('client.credits') }}"
                        class="nav-item group nav-purple {{ request()->routeIs('client.credits*') ? 'active active-purple' : '' }}"
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'">
                        <div class="flex items-center" :class="sidebarOpen ? 'w-full' : 'justify-center'">
                            <svg class="w-10 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <span x-show="sidebarOpen" x-transition class="ml-3 text-sm font-medium whitespace-nowrap">Mes
                                Crédits</span>
                        </div>
                        <div x-show="!sidebarOpen" class="tooltip">Mes Crédits</div>
                    </a>
                    @endif
                </nav>

                <!-- User Section -->
                <div class="p-4 border-t border-white/5 bg-white/5">
                    <div class="flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
                        <div class="flex items-center min-w-0" :class="sidebarOpen ? 'flex-1' : ''">
                            <div class="relative">
                                <div
                                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-bold text-sm shadow-xl">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <div
                                    class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-4 border-[#020617]">
                                </div>
                            </div>
                            <div x-show="sidebarOpen" x-transition class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-blue-400 font-medium truncate">{{ ucfirst(auth()->user()->role) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Toggle Button (at bottom) -->
                <div class="p-3 border-t border-white/5">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="w-full flex items-center justify-center py-3 rounded-xl bg-blue-500/5 hover:bg-blue-500/10 border border-white/5 transition-all group">
                        <svg :class="sidebarOpen ? 'rotate-0' : 'rotate-180'"
                            class="w-10 h-5 text-blue-400 group-hover:text-blue-300 transition-all duration-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                        </svg>
                        <span x-show="sidebarOpen" x-transition
                            class="ml-2 text-xs font-bold uppercase tracking-widest text-blue-400 group-hover:text-blue-300">Réduire</span>
                    </button>
                </div>
            </div>
        </aside>
    </div>

    <style>
        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        /* Navigation items - Improved visibility & Dashboard Colors */
        .nav-item {
            @apply relative flex items-center h-12 rounded-xl transition-all duration-300 cursor-pointer overflow-hidden;
            color: #94a3b8;
            /* Slate-400 */
            border: 1px solid transparent;
        }

        .nav-item:hover {
            @apply bg-white/5 text-white shadow-lg;
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* Semantic Menu Colors - Dashboard Consistency */
        .nav-blue svg {
            color: #3b82f6;
        }

        .nav-green svg {
            color: #22c55e;
        }

        .nav-indigo svg {
            color: #6366f1;
        }

        .nav-orange svg {
            color: #f97316;
        }

        .nav-purple svg {
            color: #a855f7;
        }

        .nav-cyan svg {
            color: #06b6d4;
        }

        /* Active States with semantic gradients */
        .nav-item.active {
            @apply text-white font-bold border-white/10 shadow-lg;
        }

        .active-blue {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0.05) 100%);
        }

        .active-green {
            background: linear-gradient(90deg, rgba(34, 197, 94, 0.2) 0%, rgba(34, 197, 94, 0.05) 100%);
        }

        .active-indigo {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, rgba(99, 102, 241, 0.05) 100%);
        }

        .active-orange {
            background: linear-gradient(90deg, rgba(249, 115, 22, 0.2) 0%, rgba(249, 115, 22, 0.05) 100%);
        }

        .active-purple {
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.2) 0%, rgba(168, 85, 247, 0.05) 100%);
        }

        .active-cyan {
            background: linear-gradient(90deg, rgba(6, 182, 212, 0.2) 0%, rgba(6, 182, 212, 0.05) 100%);
        }

        /* Indicator bar matching the semantic color */
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 25%;
            height: 50%;
            width: 4px;
            border-radius: 0 4px 4px 0;
        }

        .active-blue::before {
            background: #3b82f6;
            box-shadow: 0 0 15px #3b82f6;
        }

        .active-green::before {
            background: #22c55e;
            box-shadow: 0 0 15px #22c55e;
        }

        .active-indigo::before {
            background: #6366f1;
            box-shadow: 0 0 15px #6366f1;
        }

        .active-orange::before {
            background: #f97316;
            box-shadow: 0 0 15px #f97316;
        }

        .active-purple::before {
            background: #a855f7;
            box-shadow: 0 0 15px #a855f7;
        }

        .active-cyan::before {
            background: #06b6d4;
            box-shadow: 0 0 15px #06b6d4;
        }

        /* Tooltips for collapsed state */
        .tooltip {
            @apply absolute left-full ml-6 px-3 py-2 text-white text-xs font-bold rounded-xl opacity-0 pointer-events-none whitespace-nowrap transition-all duration-300 z-50;
            background: #1e293b;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-item:hover .tooltip {
            @apply opacity-100 translate-x-2;
        }
    </style>
