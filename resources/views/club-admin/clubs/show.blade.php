@extends('club-admin.layouts.app')

@section('title', 'Club Details')

@section('content')

<!-- Page Header -->
<div class="mb-4">
    <div class="fw-bold text-uppercase mb-1"
         style="color: #0d9488; font-size: 0.78rem; letter-spacing: 1px;">
        Club Management
    </div>

    <h2 class="fw-bold m-0" style="font-size: 2rem;">
        Club Details
    </h2>

    <p class="text-muted mt-1">
        View and manage your assigned club information.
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

<!-- Club Information Card -->
<div class="card">

    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">

        <div class="rounded-3 d-flex align-items-center justify-content-center"
             style="background: #ecfdf5;
                    color: #0d9488;
                    width: 55px;
                    height: 55px;
                    flex-shrink: 0;">

            <i class="bi bi-house fs-3"></i>

        </div>

        <div class="flex-grow-1">
            <h4 class="fw-bold mb-1">{{ $club->name }}</h4>
            <span class="text-muted">Club Information</span>
        </div>

        <span class="badge rounded-pill
            {{ $club->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
            {{ ucfirst($club->status) }}
        </span>

    </div>

    <hr>

    <!-- Club Information -->
    <div class="row g-4 my-1">

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-house me-1"></i> Club Name
            </div>

            <div class="fw-semibold">
                {{ $club->name }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-envelope me-1"></i> Club Email
            </div>

            <div class="fw-semibold text-break">
                {{ $club->email ?: 'Not provided' }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-tag me-1"></i> Category
            </div>

            <div class="fw-semibold">
                {{ $club->category }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-info-circle me-1"></i> Status
            </div>

            <div class="fw-semibold">
                {{ ucfirst($club->status) }}
            </div>
        </div>

        <div class="col-12">
            <div class="text-muted small mb-1">
                <i class="bi bi-file-text me-1"></i> Description
            </div>

            <div style="white-space: pre-wrap;">{{ $club->description ?: 'No description available.' }}</div>
        </div>

    </div>

    <hr>

    <div>
        <a href="{{ route('club_admin.club.edit') }}"
           class="btn btn-primary">

            <i class="bi bi-pencil-square me-2"></i>
            Edit Club Information

        </a>
    </div>

</div>

<!-- Danger Zone -->
<div class="card" style="border-color: #fecaca;">

    <h5 class="fw-bold text-danger mb-2">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Danger Zone
    </h5>

    <p class="text-muted small mb-3">
        Permanently deleting this club will remove its information
        and associated membership records. This action cannot be undone.
    </p>

    <div>
        <form action="{{ route('club_admin.club.destroy') }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this club? This action cannot be undone.');">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-outline-danger">

                <i class="bi bi-trash me-2"></i>
                Delete Club

            </button>

        </form>
    </div>

</div>

@endsection