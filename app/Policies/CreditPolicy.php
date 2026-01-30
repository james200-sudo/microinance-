<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Credit;
use App\Constants\Roles;

class CreditPolicy
{
    /**
     * Determine si l'utilisateur peut voir tous les crédits
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CLIENT]);
    }

    /**
     * Determine si l'utilisateur peut voir ce crédit
     */
    public function view(User $user, Credit $credit): bool
    {
        // Admin et directeur voient tout
        if (in_array($user->role, ['admin', 'directeur'])) {
            return true;
        }

        // Agent et superviseur voient les crédits qu'ils ont créés
        if (in_array($user->role, [Roles::AGENT_CREDIT, Roles::SUPERVISEUR])) {
            return $credit->requested_by === $user->id;
        }

        // Clients voient leurs propres crédits
        if ($user->role === Roles::CLIENT) {
            return $credit->client_id === $user->client_id;
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut créer un crédit
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CLIENT]);
    }

    /**
     * Determine si l'utilisateur peut demander un crédit
     */
    public function request(User $user): bool
    {
        return $user->role === 'client';
    }

    /**
     * Determine si l'utilisateur peut approuver un crédit
     */
    public function approve(User $user, Credit $credit): bool
    {
        // Seuls superviseur et directeur peuvent approuver
        return in_array($user->role, [Roles::SUPERVISEUR, Roles::DIRECTEUR, Roles::ADMIN]);
    }

    /**
     * Determine si l'utilisateur peut rejeter un crédit
     */
    public function reject(User $user, Credit $credit): bool
    {
        // Seuls superviseur et directeur peuvent rejeter
        return in_array($user->role, [Roles::SUPERVISEUR, Roles::DIRECTEUR, Roles::ADMIN]);
    }

    /**
     * Determine si l'utilisateur peut rembourser un crédit
     */
    public function repay(User $user, Credit $credit): bool
    {
        // Admin, directeur, agent, caissier peuvent enregistrer un remboursement
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER])) {
            return true;
        }

        // Clients peuvent rembourser leurs propres crédits seulement s'ils sont actifs/décaissés
        if ($user->role === Roles::CLIENT) {
            return $credit->client_id === $user->client_id && in_array($credit->status, ['active', 'disbursed']);
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut mettre à jour un crédit
     */
    public function update(User $user, Credit $credit): bool
    {
        // Seuls admin et directeur peuvent mettre à jour
        return in_array($user->role, ['admin', 'directeur']);
    }

    /**
     * Determine si l'utilisateur peut supprimer un crédit
     */
    public function delete(User $user, Credit $credit): bool
    {
        // Seuls admin peuvent supprimer
        return $user->role === 'admin';
    }
}
