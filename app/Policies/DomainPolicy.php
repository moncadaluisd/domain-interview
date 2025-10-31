<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Domain;

class DomainPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view the domain.
     * @param User $user
     * @param Domain $domain
     * @return bool
     */
    public function view(User $user, Domain $domain)
    {
        return $domain->user_id === $user->id;
    }

}
