<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal{{ $domain->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $domain->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteModalLabel{{ $domain->id }}">{{ __('Confirm Delete') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('Are you sure you want to delete this domain?') }}</p>
                <p class="text-muted mb-0"><strong>{{ $domain->domain }}</strong></p>
                <p class="text-danger small mt-2">{{ __('This action cannot be undone.') }}</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <form action="{{ route('domains.destroy', $domain->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">{{ __('Yes, Delete') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

