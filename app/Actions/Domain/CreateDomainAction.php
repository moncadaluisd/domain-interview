<?php

namespace App\Actions\Domain;

use App\Dto\Domain\CreateDomainDto;
use App\Helpers\ExtractDomain;
use App\Models\Domain;

class CreateDomainAction
{
    /**
     * Create a new domain.
     *
     * @param array $data
     * @return Domain
     */
    public function execute(CreateDomainDto $dto): Domain
    {
        $dto->domain = ExtractDomain::execute($dto->domain);
        return Domain::create($dto->toArray());
    }
}