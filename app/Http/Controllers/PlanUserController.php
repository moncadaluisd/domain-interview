<?php

namespace App\Http\Controllers;

use App\Actions\Plan\ListPlansAction;
use App\Actions\Plan\ActivatePlanAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ListPlansAction $listPlansAction)
    {
        $plans = $listPlansAction->execute();
        $user = Auth::user();
        return view('plan', compact('plans', 'user'));
    }


    /**
     * Update the plan of the user.
     * @param Request $request
     * @param ActivatePlanAction $activatePlanAction
     * @return RedirectResponse
     */
    public function updatePlan(Request $request, ActivatePlanAction $activatePlanAction)
    {
        $activatePlanAction->execute(Auth::user()->id, $request->plan_id);
        return redirect()->route('plans.index')->with('success', 'Plan activated successfully');
    }
}
