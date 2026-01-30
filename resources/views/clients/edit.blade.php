@extends('layouts.app')

@section('title', 'Modifier Client - EMF')
@section('page-title', 'Modifier le Profil Client')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-100 bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Modification Profil Client</h2>
                        <p class="text-sm font-bold text-gray-400 mt-1 uppercase tracking-widest">Mise à jour de :
                            {{ $client->full_name }}</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data"
                class="p-8 lg:p-12 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Nom --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $client->last_name) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm @error('last_name') ring-2 ring-red-500 @enderror"
                            placeholder="Ex: Kouamé">
                        @error('last_name')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $client->first_name) }}"
                            required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm @error('first_name') ring-2 ring-red-500 @enderror"
                            placeholder="Ex: Jean">
                        @error('first_name')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CNI --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Numéro CNI *</label>
                        <input type="text" name="cni_number" value="{{ old('cni_number', $client->cni_number) }}"
                            required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm @error('cni_number') ring-2 ring-red-500 @enderror"
                            placeholder="Ex: 0012345678">
                        @error('cni_number')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Téléphone *</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">+237</span>
                            <input type="tel" name="phone" value="{{ old('phone', $client->phone) }}" required
                                class="w-full pl-16 pr-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm @error('phone') ring-2 ring-red-500 @enderror"
                                placeholder="6xx xxx xxx">
                        </div>
                        @error('phone')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $client->email) }}"
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm @error('email') ring-2 ring-red-500 @enderror"
                            placeholder="client@exemple.com">
                        @error('email')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Type Activité --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Type d'Activité *</label>
                        <select name="activity_type" required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                            <option value="">-- Sélectionner --</option>
                            <option value="commerce"
                                {{ old('activity_type', $client->activity_type) === 'commerce' ? 'selected' : '' }}>
                                Commerce
                            </option>
                            <option value="agriculture"
                                {{ old('activity_type', $client->activity_type) === 'agriculture' ? 'selected' : '' }}>
                                Agriculture</option>
                            <option value="autre"
                                {{ old('activity_type', $client->activity_type) === 'autre' ? 'selected' : '' }}>Autre
                            </option>
                        </select>
                        @error('activity_type')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Localisation Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Ville *</label>
                        <input type="text" name="city" value="{{ old('city', $client->city) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                        @error('city')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 ml-1">Région *</label>
                        <input type="text" name="region" value="{{ old('region', $client->region) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm">
                        @error('region')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Adresse Complète *</label>
                    <input type="text" name="address" value="{{ old('address', $client->address) }}" required
                        class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm"
                        placeholder="Quartier, Rue, Porte...">
                    @error('address')
                        <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Description de l'Activité</label>
                    <textarea name="activity_description" rows="3"
                        class="w-full px-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white text-gray-900 transition-all shadow-sm"
                        placeholder="Décrivez brièvement l'activité du client...">{{ old('activity_description', $client->activity_description) }}</textarea>
                    @error('activity_description')
                        <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-indigo-900 ml-1">Photo d'Identité (Laisser vide pour
                            conserver)</label>
                        <input type="file" name="photo" accept="image/*"
                            class="w-full px-4 py-2 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 transition-all">
                        @error('photo')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-indigo-900 ml-1">Statut du Compte</label>
                        <select name="is_active" required
                            class="w-full px-4 py-3 bg-white border-0 rounded-xl focus:ring-2 focus:ring-indigo-500 text-gray-900 font-bold transition-all shadow-sm">
                            <option value="1" {{ old('is_active', $client->is_active) ? 'selected' : '' }}>Actif
                            </option>
                            <option value="0" {{ !old('is_active', $client->is_active) ? 'selected' : '' }}>Inactif
                            </option>
                        </select>
                        @error('is_active')
                            <span class="text-xs font-bold text-red-500 ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-6">
                    <button type="submit"
                        class="flex-1 py-4 px-6 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition-all">
                        Mettre à jour le Profil
                    </button>
                    <a href="{{ route('clients.show', $client) }}"
                        class="px-8 py-4 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
