@extends('layouts.app')

@section('title', 'Configuration des Rôles')

@section('header')
    <h2 class="font-bold text-2xl text-gray-800">Configuration des Rôles</h2>
    <p class="text-gray-600 text-sm mt-1">Définir les niveaux d'accès et permissions</p>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Gestion des Rôles</h3>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Définissez les accès et
                        permissions système</p>
                </div>
                <a href="{{ route('roles.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-blue-700 transition-all shadow-md active:scale-95">
                    Nouveau Rôle
                </a>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($roles as $role)
                        <div
                            class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div
                                        class="p-3 bg-blue-50 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04a11.357 11.357 0 00-1.026 5.413c0 5.38 3.539 10.109 8.618 11.896a11.956 11.956 0 008.618-11.896c0-1.89-.467-3.682-1.288-5.253z" />
                                        </svg>
                                    </div>
                                    <span
                                        class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold uppercase rounded border border-gray-200">
                                        {{ $role->users_count ?? 0 }} Utilisateurs
                                    </span>
                                </div>

                                <h4
                                    class="text-lg font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">
                                    {{ ucfirst($role->name) }}</h4>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Système d'accès
                                </p>

                                <div class="flex flex-wrap gap-1.5 mb-6">
                                    @forelse($role->permissions->take(3) as $permission)
                                        <span
                                            class="px-2 py-0.5 bg-gray-50 text-gray-500 text-[9px] font-bold rounded uppercase border border-gray-100">
                                            {{ str_replace('_', ' ', $permission->name) }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] font-bold text-gray-400 italic">Aucune permission</span>
                                    @endforelse
                                    @if ($role->permissions->count() > 3)
                                        <span
                                            class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-bold rounded uppercase border border-blue-100">
                                            +{{ $role->permissions->count() - 3 }} autres
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 pt-4 border-t border-gray-50">
                                    <a href="{{ route('roles.edit', $role) }}"
                                        class="flex-1 text-center py-2 bg-gray-50 text-gray-600 text-[10px] font-bold uppercase tracking-widest rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                                        Modifier
                                    </a>
                                    @if (!in_array($role->name, ['admin', 'directeur', 'client']))
                                        <form action="{{ route('roles.destroy', $role) }}" method="POST"
                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rôle ?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-600 hover:text-white transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Aucun rôle défini</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
