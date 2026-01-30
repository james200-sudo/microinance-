<section class="space-y-6">
    <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
        <div class="flex">
            <svg class="w-5 h-5 text-red-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
            <div class="text-sm text-red-800">
                <p class="font-medium">Attention : Cette action est irréversible</p>
                <p class="mt-1">Une fois votre compte supprimé, toutes vos ressources et données seront définitivement
                    effacées.</p>
            </div>
        </div>
    </div>

    <button type="button" onclick="document.getElementById('confirm-user-deletion').classList.remove('hidden')"
        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
        Supprimer le compte
    </button>

    {{-- Confirmation Modal --}}
    <div id="confirm-user-deletion"
        class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Êtes-vous sûr de vouloir supprimer votre compte ?</h3>
                <p class="text-sm text-gray-600 mb-6">
                    Cette action est définitive. Toutes vos données seront supprimées de manière permanente.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                    @csrf
                    @method('delete')

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmez avec votre mot de passe
                        </label>
                        <input id="password" name="password" type="password" placeholder="Mot de passe" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('password', 'userDeletion') border-red-500 @enderror">
                        @error('password', 'userDeletion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3">
                        <button type="button"
                            onclick="document.getElementById('confirm-user-deletion').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                            Supprimer définitivement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
