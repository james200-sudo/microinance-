<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Account;
use App\Constants\Roles;

class AccountPolicy
{
    /**
     * Determine si l'utilisateur peut voir tous les comptes
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CAISSIER]);
    }

    /**
     * Determine si l'utilisateur peut voir ce compte
     */
    public function view(User $user, Account $account): bool
    {
        // Admin et directeur voient tout
        if (in_array($user->role, ['admin', 'directeur'])) {
            return true;
        }

        // Agents et superviseurs voient les comptes de leurs clients
        if (in_array($user->role, [Roles::AGENT_CREDIT, Roles::SUPERVISEUR])) {
            return true;
        }

        // Caissiers voient tous les comptes
        if ($user->role === 'caissier') {
            return true;
        }

        // Clients ne voient que leurs propres comptes
        if ($user->role === Roles::CLIENT) {
            return $account->client_id === $user->client_id;
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut créer un compte
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT]);
    }

    /**
     * Determine si l'utilisateur peut mettre à jour ce compte
     */
    public function update(User $user, Account $account): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::SUPERVISEUR]);
    }

    /**
     * Determine si l'utilisateur peut supprimer ce compte
     */
    public function delete(User $user, Account $account): bool
    {
        return in_array($user->role, ['admin', 'directeur']);
    }

    /**
     * Determine si l'utilisateur peut effectuer un dépôt
     */
    public function deposit(User $user, Account $account): bool
    {
        // Admin, directeur, agent, caissier peuvent faire des dépôts
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER])) {
            return true;
        }

        // Les clients peuvent faire des dépôts sur leurs propres comptes
        if ($user->role === Roles::CLIENT) {
            return $account->client_id === $user->client_id;
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut effectuer un retrait
     */
    public function withdraw(User $user, Account $account): bool
    {
        // Admin, directeur, agent, caissier peuvent faire des retraits
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER])) {
            return true;
        }

        // Les clients peuvent faire des retraits sur leurs propres comptes
        if ($user->role === Roles::CLIENT) {
            return $account->client_id === $user->client_id && $account->balance > 0;
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut effectuer un dépôt mobile money
     */
    public function depositMobileMoney(User $user, Account $account): bool
    {
        // Clients peuvent faire des dépôts mobile money sur leurs comptes
        if ($user->role === 'client') {
            return $account->client_id === $user->id;
        }

        // Caissier peut aussi effectuer un dépôt mobile money (pour un client)
        return $user->role === 'caissier';
    }

    /**
     * Determine si l'utilisateur peut effectuer un retrait mobile money
     */
    public function withdrawMobileMoney(User $user, Account $account): bool
    {
        // Clients peuvent faire des retraits mobile money sur leurs comptes
        if ($user->role === 'client') {
            return $account->client_id === $user->id && $account->balance > 0;
        }

        // Caissier peut aussi effectuer un retrait mobile money
        return $user->role === 'caissier' && $account->balance > 0;
    }

    /**
     * Determine si l'utilisateur peut voir l'historique des transactions
     */
    public function viewTransactionHistory(User $user, Account $account): bool
    {
        // Admin et directeur voient tout
        if (in_array($user->role, ['admin', 'directeur'])) {
            return true;
        }

        // Agents, superviseurs et caissiers peuvent voir l'historique
        if (in_array($user->role, [Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CAISSIER])) {
            return true;
        }

        // Clients voient l'historique de leurs comptes
        if ($user->role === Roles::CLIENT) {
            return $account->client_id === $user->client_id;
        }

        return false;
    }

    

    /**
     * Determine si l'utilisateur peut voir l'historique
     */
    public function viewHistory(User $user, Account $account): bool
    {
        return $this->view($user, $account);
    }
}
