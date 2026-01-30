<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Transaction;
use App\Constants\Roles;

class TransactionPolicy
{
    /**
     * Determine si l'utilisateur peut voir toutes les transactions
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CAISSIER, Roles::CLIENT]);
    }

    /**
     * Determine si l'utilisateur peut voir cette transaction
     */
    public function view(User $user, Transaction $transaction): bool
    {
        // Admin et directeur voient tout
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR])) {
            return true;
        }

        // Agent, supervisor, et caissier voient les transactions qu'ils ont traitées
        if (in_array($user->role, [Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CAISSIER])) {
            return $transaction->processed_by === $user->id;
        }

        // Clients voient les transactions de leurs comptes
        if ($user->role === Roles::CLIENT) {
            return $transaction->account->client_id === $user->client_id;
        }

        return false;
    }

    /**
     * Determine si l'utilisateur peut imprimer/télécharger le reçu
     */
    public function receipt(User $user, Transaction $transaction): bool
    {
        // Reuse the same rules as view: those who can view can get the receipt
        return $this->view($user, $transaction);
    }

    /**
     * Determine si l'utilisateur peut créer une transaction
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER]);
    }

    /**
     * Determine si l'utilisateur peut enregistrer un dépôt
     */
    public function deposit(User $user): bool
    {
        // Tous les rôles sauf client peuvent créer un dépôt (mais le caissier est principal)
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER]);
    }

    /**
     * Determine si l'utilisateur peut enregistrer un retrait
     */
    public function withdraw(User $user): bool
    {
        // Tous les rôles sauf client peuvent créer un retrait
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::CAISSIER]);
    }

    /**
     * Determine si l'utilisateur peut annuler une transaction
     */
    public function cancel(User $user, Transaction $transaction): bool
    {
        // Seuls admin et directeur peuvent annuler
        return in_array($user->role, ['admin', 'directeur']);
    }

    /**
     * Determine si l'utilisateur peut reverser une transaction
     */
    public function reverse(User $user, Transaction $transaction): bool
    {
        // Seuls admin et directeur peuvent reverser
        return in_array($user->role, ['admin', 'directeur']);
    }

    /**
     * Determine si l'utilisateur peut exporter les transactions
     */
    public function export(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::SUPERVISEUR]);
    }

    /**
     * Determine si l'utilisateur peut mettre à jour une transaction
     */
    public function update(User $user, Transaction $transaction): bool
    {
        // Seuls admin peuvent mettre à jour
        return $user->role === 'admin';
    }

    /**
     * Determine si l'utilisateur peut supprimer une transaction
     */
    public function delete(User $user, Transaction $transaction): bool
    {
        // Seuls admin peuvent supprimer
        return $user->role === 'admin';
    }
}
