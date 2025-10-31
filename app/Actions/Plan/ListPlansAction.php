<?php

namespace App\Actions\Plan;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Collection;

class ListPlansAction
{
    /**
     * List the plans.
     *
     * @return Collection
     */
    public function execute(): Collection
    {
        return Plan::all();
    }
}