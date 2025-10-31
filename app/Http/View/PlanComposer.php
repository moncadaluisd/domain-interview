<?php

namespace App\Http\View;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlanComposer
{
    /*(
    * Compose the view with the user plan.
    * @param View $view
    * @return void
    */
    public function compose(View $view): void
    {
        $userPlan = null;

        if (Auth::check()) {
            $userPlan = Auth::user()->plan;
        }

        $view->with('userPlan', $userPlan);
    }
}