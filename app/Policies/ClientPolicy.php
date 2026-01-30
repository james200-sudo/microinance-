<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Client;
use App\Constants\Roles;

class ClientPolicy
{
    /**
     * Determine who can view any client.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT, Roles::SUPERVISEUR, Roles::CAISSIER]);
    }

    /**
     * Determine if the user can view the client.
     */
    public function view(User $user, Client $client): bool
    {
        if (in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::SUPERVISEUR, Roles::AGENT_CREDIT, Roles::CAISSIER])) {
            return true;
        }

        // Client user can view their own record
        if ($user->role === Roles::CLIENT) {
            return $user->client_id === $client->id;
        }

        return false;
    }

    /**
     * Determine if the user can create clients.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT]);
    }

    /**
     * Determine if the user can update the client.
     */
    public function update(User $user, Client $client): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR, Roles::AGENT_CREDIT]);
    }

    /**
     * Determine if the user can delete the client.
     */
    public function delete(User $user, Client $client): bool
    {
        return in_array($user->role, [Roles::ADMIN, Roles::DIRECTEUR]);
    }
}
