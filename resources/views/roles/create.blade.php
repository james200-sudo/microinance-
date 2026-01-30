@extends('layouts.app')

@section('title', 'Nouveau Rôle')

@section('content')
    <div class="max-w-6xl mx-auto py-6">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <div class="p-8 border-b border-gray-100 bg-gray-50">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Nouveau Rôle</h1>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">Définir un nouveau
                                profil utilisateur</p>
                        </div>
                        <div class="flex gap-4">
                            <a href="{{ route('roles.index') }}"
                                class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm">
                                Annuler
                            </a>
                            <button type="submit"
                                class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-lg shadow hover:bg-blue-700 transition-all text-sm">
                                Créer le Rôle
                            </button>
                        </div>
                    </div>

                    <div class="mt-8 max-w-md">
                        <label for="name" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nom
                            du Rôle (Slug)</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="ex: gestionnaire_compte"
                            class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 text-gray-900 font-bold focus:ring-2 focus:ring-blue-500 transition-all mt-2">
                        @error('name')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="p-8 md:p-12 bg-gray-50/50">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-8">Attribuer Permissions
                        Initiales</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($permissions as $group => $groupPermissions)
                            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                                <div class="flex items-center gap-3 mb-6">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xs">
                                        {{ strtoupper(substr($group, 0, 1)) }}
                                    </div>
                                    <h4 class="text-sm font-bold text-gray-900 capitalize">{{ $group }}</h4>
                                </div>

                                <div class="space-y-4">
                                    @foreach ($groupPermissions as $permission)
                                        <label class="flex items-center cursor-pointer group">
                                            <div class="relative">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                                    {{ is_array(old('permissions')) && in_array($permission->name, old('permissions')) ? 'checked' : '' }}
                                                    class="sr-only peer">
                                                <div
                                                    class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:bg-blue-600 transition-all">
                                                </div>
                                                <div
                                                    class="absolute left-1 top-1 w-3 h-3 bg-white rounded-full peer-checked:translate-x-4 transition-all shadow-sm">
                                                </div>
                                            </div>
                                            <span
                                                class="ml-4 text-[11px] font-bold text-gray-500 group-hover:text-blue-600 transition-colors uppercase tracking-tight">
                                                {{ str_replace(['.', $group . ' '], ['', ''], str_replace($group . '.', '', $permission->name)) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
