<?php

namespace App\Actions\Domain;

use App\Dto\Domain\UpdateDomainDto;
use App\Models\Domain;

class UpdateDomainAction
{
    /**
     * Update a domain.
     *
     * @param UpdateDomainDto $dto
     * @return Domain
     */
    public function execute(Domain $domain, UpdateDomainDto $dto): Domain
    {
        if($domain->user_id !== $dto->userId){
            throw new \Exception('You are not authorized to update this domain');
        }
        $domain->update($dto->toArray());
        return $domain;
    }
}