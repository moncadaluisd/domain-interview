@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
           @include('components.domain-input')
    </div>
</div>

<div class="container mt-5">
    @include('components.notifications')
</div>

<div class="mt-5">
    @include('components.domain-list')
</div>
@endsection
