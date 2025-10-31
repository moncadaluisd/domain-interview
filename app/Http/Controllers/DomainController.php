<?php

namespace App\Http\Controllers;

use App\Actions\Domain\CreateDomainAction;
use App\Actions\Domain\DeleteDomainAction;
use App\Actions\Domain\UpdateDomainAction;
use App\Dto\Domain\CreateDomainDto;
use App\Dto\Domain\UpdateDomainDto;
use App\Http\Requests\CreateDomainRequest;
use App\Http\Requests\UpdateDomainRequest;
use App\Models\Domain;
use Illuminate\Support\Facades\Auth;

class DomainController extends Controller
{

    /**
     * Store a new domain.
     * @param CreateDomainRequest $request
     * @param CreateDomainAction $createDomainAction
     * @return RedirectResponse
     */
    public function store(CreateDomainRequest $request, CreateDomainAction $createDomainAction)
    {
        $dto = new CreateDomainDto(
            $request->validated('domain'),
            Auth::user()->id,
        );
        $createDomainAction->execute($dto);
        return redirect()->route('dashboard')->with('success', 'Domain created successfully');
    }

    /**
     * Edit the Domain View
     * @param Domain $domain
     * @return View
     */
    public function edit(Domain $domain)
    {
        $this->authorize('view', $domain);
        return view('domain', compact('domain'));
    }


    /**
     * Update the Domain
     * @param Domain $domain
     * @param UpdateDomainRequest $request
     * @param UpdateDomainAction $updateDomainAction
     * @return RedirectResponse
     */
    public function update(Domain $domain, UpdateDomainRequest $request, UpdateDomainAction $updateDomainAction)
    {
        $dto = new UpdateDomainDto(
            $domain->id,
            $request->validated('domain'),
            Auth::user()->id,
        );
        $updateDomainAction->execute($domain, $dto);
        return redirect()->route('dashboard')->with('success', 'Domain updated successfully');
    }

    /**
     * Remove the Domain
     * @param Domain $domain
     * @param DeleteDomainAction $deleteDomainAction
     * @return RedirectResponse
     */
    public function destroy(Domain $domain, DeleteDomainAction $deleteDomainAction)
    {
        $deleteDomainAction->execute($domain, Auth::user()->id);
        return redirect()->route('dashboard')->with('success', 'Domain deleted successfully');
    }
}
