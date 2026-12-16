@extends('club-admin.layouts.app')

@section('title', 'No Club Assigned')

@section('content')

<!-- Page Header -->
<div class="mb-4">
    <div class="fw-bold text-uppercase mb-1"
         style="color: #0d9488; font-size: 0.78rem; letter-spacing: 1px;">
        Overview
    </div>

    <h2 class="fw-bold m-0" style="font-size: 2rem;">
        Club Admin Dashboard
    </h2>

    <p class="text-muted mt-1">
        Welcome back, {{ Auth::user()->name }}!
    </p>
</div>

<!-- Success Message -->
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show mb-4"
         role="alert">

        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif

<!-- No Club Assigned Card -->
<div class="card">

    <div class="text-center py-5 px-3">

        <!-- Club Icon -->
        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
             style="background: #f0fdfa;
                    color: #0d9488;
                    width: 85px;
                    height: 85px;">

            <i class="bi bi-house" style="font-size: 2.5rem;"></i>

        </div>

        <!-- Status Badge -->
        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2 mb-3">
            Unassigned
        </span>

        <h3 class="fw-bold mb-3">
            No Club Assigned
        </h3>

        <p class="text-muted mx-auto mb-4"
           style="max-width: 550px;">

            Your Club Admin account is active, but you
            currently have no assigned club.

        </p>

        <!-- Account Status -->
        <div class="rounded-3 border mx-auto p-3 mb-4"
             style="background: #f8fafc; max-width: 400px;">

            <div class="text-muted small mb-2">
                <i class="bi bi-person-check me-1"></i>
                Account Status
            </div>

            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                {{ ucfirst(Auth::user()->status) }}
            </span>

        </div>

        <p class="text-muted small mx-auto mb-0"
           style="max-width: 500px;">

            <i class="bi bi-info-circle me-1"></i>
            Please contact the System Admin for further assistance.
            Club Management will be available once a club
            has been assigned to your account.

        </p>

    </div>

</div>

@endsection