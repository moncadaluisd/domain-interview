@extends('layouts.app')

@section('content')
    <div class="container">
        <div>
            <a href="{{ route('dashboard') }}" class="text-muted d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-left">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M15 6l-6 6l6 6" />
                </svg>
                {{ __('Back to Dashboard') }}
            </a>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                @include('components.domain-input', ['model' => $domain])
            </div>
        </div>

        <div class="row justify-content-center mt-3">
            <div class="col-md-8">
                <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $domain->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7l16 0"/>
                        <path d="M10 11l0 6"/>
                        <path d="M14 11l0 6"/>
                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                    </svg>
                    {{ __('Delete Domain') }}
                </button>
            </div>
        </div>

        <div class="container mt-5">
            @include('components.notifications')
        </div>

        @include('components.delete-modal', ['domain' => $domain])
    @endsection
