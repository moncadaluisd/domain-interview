@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Users</h1>
        </div>

        <div class="card border-0 ">
            <div class="card-body p-0">
                <div class="table-responsive ">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 ps-4">Name</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Plan</th>
                                <th class="border-0">Role</th>
                                <th class="border-0">Domains</th>
                                <th class="border-0">Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                                    <td class="text-muted">{{ $user->email }}</td>
                                    <td>
                                        @if($user->plan)
                                            <span class="badge bg-primary">{{ $user->plan->name }}</span>
                                        @else
                                            <span class="badge bg-light text-dark">No Plan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->is_admin)
                                            <span class="badge bg-danger">Admin</span>
                                        @else
                                            <span class="badge bg-secondary">User</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ $user->domains->count() }}</span>
                                    </td>
                                    <td class="text-muted">{{ $user->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No users found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($users->hasPages())
  
            {{-- Pagination --}}
        
                <div class="mt-4">
                    @include('components.pagination', ['paginator' => $users])
                </div>
            
        @endif
    </div>
@endsection
