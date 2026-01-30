@extends('layouts.app')

@section('title', 'Mon Profil')

@section('header')
    <h2 class="font-bold text-2xl text-gray-800">Mon Profil</h2>
    <p class="text-gray-600 text-sm mt-1">Gérez vos informations personnelles et votre sécurité</p>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        {{-- Profile Information --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Informations du Profil</h3>
                <p class="text-sm text-gray-600 mt-1">Mettez à jour vos informations personnelles et votre adresse email</p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Update Password --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Modifier le Mot de Passe</h3>
                <p class="text-sm text-gray-600 mt-1">Assurez-vous d'utiliser un mot de passe long et sécurisé</p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="bg-white rounded-xl shadow-sm border border-red-200">
            <div class="px-6 py-4 border-b border-red-200 bg-red-50">
                <h3 class="text-lg font-bold text-red-900">Supprimer le Compte</h3>
                <p class="text-sm text-red-700 mt-1">Une fois supprimé, toutes vos données seront définitivement effacées
                </p>
            </div>
            <div class="p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
