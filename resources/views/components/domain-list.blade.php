<div class="card bg-white shadow-lg border-0">

    <div class="card-body">
        
        
        <div class="mb-4">
            <h5 class="card-title">{{ __('Domains') }}</h5>
        </div>


        <div>
            @if ($domains->count() > 0)
                @foreach ($domains as $domain)
                    <div class="card border-0 mt-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="ms-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-world-search">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M21 12a9 9 0 1 0 -9 9" />
                                        <path d="M3.6 9h16.8" />
                                        <path d="M3.6 15h7.9" />
                                        <path d="M11.5 3a17 17 0 0 0 0 18" />
                                        <path d="M12.5 3a16.984 16.984 0 0 1 2.574 8.62" />
                                        <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M20.2 20.2l1.8 1.8" />
                                    </svg>
                                </div>
                                <div class="ms-3">
                                   <a href="{{ route('domains.edit', $domain->id) }}"><h5 class="mb-0">{{ $domain->domain }}</h5></a>
                                </div>

                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <span class="small text-muted">{{ $domain->created_at->diffForHumans() }}</span>
                                
                            </div>
                        </div>
                    </div>

                @endforeach
            @else
                <div class="text-center py-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mood-puzzled">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14.986 3.51a9 9 0 1 0 1.514 16.284c2.489 -1.437 4.181 -3.978 4.5 -6.794" />
                        <path d="M10 10h.01" />
                        <path d="M14 8h.01" />
                        <path d="M12 15c1 -1.333 2 -2 3 -2" />
                        <path d="M20 9v.01" />
                        <path d="M20 6a2.003 2.003 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483" />
                    </svg>
                    <h5 class="text-muted">{{ __('No domains found') }}</h5>
                    <p class="text-muted">{{ __('Add a domain to get started') }}</p>
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if ($domains->count() > 0)
            <div class="mt-4">
                @include('components.pagination', ['paginator' => $domains])
            </div>
        @endif

    </div>
</div>
</div>
