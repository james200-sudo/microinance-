@extends('layouts.app')

@section('title', 'Modifier l'Utilisateur')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="p-8 md:p-12">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Modifier l'Accès</h1>
                    <p class="text-slate-500 font-medium">Mettre à jour les informations et les permissions de <span class="text-blue-600 font-bold">{{ $user->name }}</span></p>
                </div>
                <a href="{{ route('users.index') }}" class="px-6 py-3 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-slate-100 transition-all">
                    Retour
                </a>
            </div>

            <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Name --}}
                    <div class="space-y-3">
                        <label for="name" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nom Complet</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required 
                            class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-slate-900 font-bold focus:bg-white focus:border-blue-600 focus:ring-0 transition-all">
                        @error('name') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-3">
                        <label for="email" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Adresse Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required 
                            class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-slate-900 font-bold focus:bg-white focus:border-blue-600 focus:ring-0 transition-all">
                        @error('email') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Role --}}
                    <div class="space-y-3">
                        <label for="role" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Rôle Principal</label>
                        <div class="relative group">
                            <select id="role" name="role" required class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-slate-900 font-bold focus:bg-white focus:border-blue-600 focus:ring-0 transition-all appearance-none cursor-pointer">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ (old('role') == $role->name || $user->hasRole($role->name)) ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                        @error('role') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-3">
                        <label for="password" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nouveau Mot de Passe (Optionnel)</label>
                        <input type="password" id="password" name="password" 
                            class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-slate-900 font-bold focus:bg-white focus:border-blue-600 focus:ring-0 transition-all" placeholder="Laisser vide pour ne pas changer">
                        @error('password') <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="password_confirmation" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Confirmer Mot de Passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                            class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-6 py-4 text-slate-900 font-bold focus:bg-white focus:border-blue-600 focus:ring-0 transition-all">
                    </div>
                </div>

                <div class="pt-8 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="flex-1 py-5 bg-slate-900 text-white text-xs font-black uppercase tracking-widest rounded-3xl shadow-xl shadow-slate-200 hover:bg-slate-800 hover:-translate-y-1 transition-all active:scale-95">
                        Mettre à jour l'utilisateur
                    </button>
                    <button type="reset" class="px-12 py-5 bg-slate-50 text-slate-400 text-xs font-black uppercase tracking-widest rounded-3xl hover:bg-slate-100 transition-all">
                        Réinitialiser
                    </button>
                </div>
            </form>

            {{-- Roles Matrix Placeholder --}}
            <div class="mt-16 p-8 bg-blue-50/50 rounded-[2rem] border border-blue-100">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-blue-900 uppercase tracking-tight mb-2">Note sur les Permissions</h4>
                        <p class="text-blue-800/80 text-xs font-medium leading-relaxed">
                            Les permissions sont héritées du rôle principal sélectionné ci-dessus. Vous pouvez créer de nouveaux rôles avec des sets de permissions personnalisés dans la section <a href="{{ route('roles.index') }}" class="underline font-black">Gestion des Rôles</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
