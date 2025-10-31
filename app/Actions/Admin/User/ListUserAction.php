<?php

namespace App\Actions\Admin\User;

use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;

class ListUserAction
{
    /**
     * List the users.
     *
     * @param int $perPage
     * @return Paginator
     */
    public function execute(int $perPage = 20): Paginator
    {
        return User::with(['plan', 'domains'])
            ->orderBy('created_at', 'desc')
            ->simplePaginate($perPage);
    }
}