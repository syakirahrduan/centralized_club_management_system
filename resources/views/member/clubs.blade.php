@extends('layouts.member')

@section('title', 'My Clubs')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">My Clubs</h2>
        <p class="text-muted">
            View all clubs associated with your Member account.
        </p>
    </div>

    @if ($clubs->isEmpty())

        <div class="card p-5 text-center">
            <i class="bi bi-people fs-1 text-muted mb-3"></i>

            <h5 class="fw-bold">No Clubs Yet</h5>

            <p class="text-muted mb-0">
                You are not currently associated with any clubs.
            </p>
        </div>

    @else

        <div class="row g-3">

            @foreach ($clubs as $club)

                <div class="col-md-6 col-lg-4">
                    <div class="card p-4 h-100">

                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-people-fill fs-2 text-success me-3"></i>

                            <h5 class="fw-bold mb-0">
                                {{ $club->name }}
                            </h5>
                        </div>

                        <div class="mt-auto">
                            <span class="text-muted me-2">Membership Status:</span>

                            @if ($club->pivot->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif ($club->pivot->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($club->pivot->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($club->pivot->status ?? 'Unknown') }}
                                </span>
                            @endif
                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @endif

@endsection