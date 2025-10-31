<?php

namespace App\Dto\Domain;

class CreateDomainDto
{
    /**
     * Create a new domain DTO.
     *
     * @param string $domain
     * @param int $userId
     */
    public function __construct(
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
            'domain' => $this->domain,
            'user_id' => $this->userId,
        ];
    }
}