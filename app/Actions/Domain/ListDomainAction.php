<?php

namespace App\Actions\Domain;

use App\Models\Domain;
use Illuminate\Contracts\Pagination\Paginator;

class ListDomainAction
{
    /**
     * List the domains for a user.
     *
     * @param int $userId
     * @param int $perPage
     * @return Paginator
     */
    public function execute(int $userId, int $perPage = 5): Paginator
    {
        return Domain::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->simplePaginate($perPage);
    }
}