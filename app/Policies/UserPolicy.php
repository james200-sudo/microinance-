<?php

namespace App\Policies;

use App\Models\User;
use App\Constants\Roles;

class UserPolicy
{
    /**
     * Determine si l'utilisateur peut voir tous les utilisateurs
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::SUPERVISEUR]);
    }

    /**
     * Determine si l'utilisateur peut voir cet utilisateur
     */
    public function view(User $user, User $model): bool
    {
        // Admin et directeur peuvent voir tous les utilisateurs
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR])) {
            return true;
        }

        // Supervisor peut voir les utilisateurs de son département
        if ($user->role === 'supervisor') {
            return $model->department === $user->department;
        }

        // Un utilisateur peut voir son propre profil
        return $user->id === $model->id;
    }

    /**
     * Determine si l'utilisateur peut créer un utilisateur
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'directeur']);
    }

    /**
     * Determine si l'utilisateur peut mettre à jour un utilisateur
     */
    public function update(User $user, User $model): bool
    {
        // Admin et directeur peuvent mettre à jour tous les utilisateurs
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR])) {
            return true;
        }

        // Un utilisateur peut mettre à jour son propre profil
        return $user->id === $model->id;
    }

    /**
     * Determine si l'utilisateur peut supprimer un utilisateur
     */
    public function delete(User $user, User $model): bool
    {
        // Seuls admin peuvent supprimer
        return $user->role === 'admin';
    }

    /**
     * Determine si l'utilisateur peut réinitialiser le mot de passe
     */
    public function resetPassword(User $user, User $model): bool
    {
        // Admin et directeur peuvent réinitialiser le mot de passe
        if (in_array($user->role, ['admin', 'directeur'])) {
            return true;
        }

        // Un utilisateur peut réinitialiser son propre mot de passe
        return $user->id === $model->id;
    }

    /**
     * Determine si l'utilisateur peut changer le rôle
     */
    public function changeRole(User $user, User $model): bool
    {
        // Seuls admin et directeur peuvent changer les rôles
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR]);
    }

    /**
     * Determine si l'utilisateur peut désactiver un utilisateur
     */
    public function deactivate(User $user, User $model): bool
    {
        // Seuls admin et directeur peuvent désactiver
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR]);
    }

    /**
     * Determine si l'utilisateur peut activer un utilisateur
     */
    public function activate(User $user, User $model): bool
    {
        // Seuls admin et directeur peuvent activer
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR]);
    }
}
