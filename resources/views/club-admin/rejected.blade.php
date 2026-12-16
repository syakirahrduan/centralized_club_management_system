@extends('club-admin.layouts.app')

@section('title', 'Application Rejected')

@section('content')

<!-- Page Header -->
<div class="mb-4">
    <div class="fw-bold text-uppercase mb-1"
         style="color: #0d9488; font-size: 0.78rem; letter-spacing: 1px;">
        Overview
    </div>

    <h2 class="fw-bold m-0" style="font-size: 2rem;">
        Application Status
    </h2>

    <p class="text-muted mt-1">
        Track the status of your Club Admin application.
    </p>
</div>

<!-- Rejected Application Card -->
<div class="card">

    <div class="text-center py-5 px-3">

        <!-- Rejected Icon -->
        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
             style="background: #fef2f2;
                    color: #dc2626;
                    width: 85px;
                    height: 85px;">

            <i class="bi bi-x-circle" style="font-size: 2.5rem;"></i>

        </div>

        <!-- Status Badge -->
        <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis px-3 py-2 mb-3">
            Rejected
        </span>

        <h3 class="fw-bold mb-3">
            Application Rejected
        </h3>

        <p class="text-muted mx-auto mb-4" style="max-width: 550px;">
            Unfortunately, your request to manage
            <strong>{{ Auth::user()->requested_club_name }}</strong>
            has been declined by the System Admin.
        </p>

        <!-- Requested Club -->
        <div class="rounded-3 border mx-auto p-3 mb-4"
             style="background: #f8fafc; max-width: 400px;">

            <div class="text-muted small mb-2">
                <i class="bi bi-house me-1"></i>
                Requested Club
            </div>

            <div class="fw-bold">
                {{ Auth::user()->requested_club_name }}
            </div>

        </div>

        <p class="text-muted small mx-auto mb-0"
           style="max-width: 500px;">

            <i class="bi bi-info-circle me-1"></i>
            Please contact the System Admin if you need
            further clarification regarding your application.

        </p>

    </div>

</div>

@endsection