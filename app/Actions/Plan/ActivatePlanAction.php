<?php

namespace App\Actions\Plan;

use App\Models\User;

class ActivatePlanAction
{
    /**
     * Activate a plan.
     *
     * @param int $userId
     * @param int $planId
     * @return void
     */
    public function execute(int $userId, int $planId): bool
    {
        $user = User::find($userId);
        if(!$user){
            throw new \Exception('User not found');
        }
        $user->plan_id = $planId;
        $user->save();

        return true;
    }
}