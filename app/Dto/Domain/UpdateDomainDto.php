<?php

namespace App\Dto\Domain;

class UpdateDomainDto
{
    /**
     * Create a new update domain DTO.
     *
     * @param int $id
     * @param string $domain
     */
    public function __construct(
        public int $id,
        public string $domain,
        public int $userId,
    ) {}

    /**
     * Convert the DTO to an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'domain' => $this->domain,
        ];
    }
}