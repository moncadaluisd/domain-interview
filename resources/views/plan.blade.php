@extends('layouts.app')

@section('content')
    <div class="container py-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="text-center mb-5">
            <h1 class="fw-bold">Choose Your Plan</h1>
            <p class="text-muted">Select the perfect plan for your needs</p>
        </div>

        <div class="row g-4">
            @foreach($plans as $plan)
                @php
                    $isSelected = $user && $user->plan_id === $plan->id;
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm {{ $isSelected ? 'border-success bg-light' : '' }}">
                        <div class="card-body d-flex flex-column">
                            @if($isSelected)
                                <div class="badge bg-success position-absolute top-0 start-50 translate-middle">Current Plan</div>
                            @endif
                            <h3 class="card-title text-center fw-bold">{{ $plan->name }}</h3>
                            <div class="text-center my-4">
                                <h2 class="display-4 fw-bold">${{ number_format($plan->price, 0) }}<small class="text-muted fs-6">/mo</small></h2>
                            </div>
                            <ul class="list-unstyled mb-4">
                                @foreach($plan->features as $feature => $value)
                                    <li class="mb-3">
                                        <i class="text-success">✓</i>
                                        @if($value)
                                            <strong>{{ $feature }}:</strong> {{ $value }}
                                        @else
                                            {{ $feature }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            @if($isSelected)
                                <button class="btn btn-success btn-lg w-100 mt-auto" disabled>Selected</button>
                            @else
                                <form action="{{ route('plans.updatePlan') }}" method="POST" class="mt-auto">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <button type="submit" class="btn btn-outline-primary btn-lg w-100">Buy</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@endsection
