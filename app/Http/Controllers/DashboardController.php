<?php

namespace App\Http\Controllers;

use App\Actions\Domain\ListDomainAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ListDomainAction $listDomainAction)
    {
        $userId = Auth::user()->id;
        $domains = $listDomainAction->execute($userId);
        return view('dashboard', [
            'domains' => $domains,
        ]);
    }
}
