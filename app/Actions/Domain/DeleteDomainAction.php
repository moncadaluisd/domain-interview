<?php

namespace App\Actions\Domain;

use App\Models\Domain;

class DeleteDomainAction
{
    /**
     * Delete a domain.
     *
     * @param int $id
     * @return void
     */
    public function execute(Domain $domain, int $userId): bool
    {
        if($domain->user_id !== $userId){
            throw new \Exception('You are not authorized to delete this domain');
        }
        $domain->delete();

        return true;
    }
}