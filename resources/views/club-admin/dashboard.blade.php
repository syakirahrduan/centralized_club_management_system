@extends('club-admin.layouts.app')

@section('title', 'Dashboard')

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
        Manage your club information and activities.
    </p>
</div>

<!-- Approval Notification -->
@foreach ($notifications as $notification)

    <div class="alert d-flex align-items-start gap-3 mb-4"
         style="background: #ecfdf5;
                border: 1px solid #a7f3d0;
                border-radius: 12px;
                color: #065f46;">

        <i class="bi bi-check-circle-fill fs-4"></i>

        <div class="flex-grow-1">
            <h6 class="fw-bold mb-2">
                {{ $notification->data['title'] }}
            </h6>

            <p class="mb-0">
                {{ $notification->data['message'] }}
            </p>
        </div>

        <form action="{{ route('club_admin.notifications.dismiss', $notification->id) }}"
              method="POST">

            @csrf

            <button type="submit"
                    class="btn-close"
                    aria-label="Dismiss notification"
                    title="Dismiss notification">
            </button>

        </form>

    </div>

@endforeach

<!-- Assigned Club Card -->
<div class="card">

    <div class="d-flex align-items-center gap-3 mb-3">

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
            <span class="text-muted">Your assigned club</span>
        </div>

        <span class="badge rounded-pill
            {{ $club->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
            {{ ucfirst($club->status) }}
        </span>

    </div>

    <hr>

    <div class="row g-4 my-1">

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-tag me-1"></i> Category
            </div>
            <div class="fw-semibold">{{ $club->category }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted small mb-1">
                <i class="bi bi-envelope me-1"></i> Club Email
            </div>
            <div class="fw-semibold text-break">
                {{ $club->email ?: 'Not provided' }}
            </div>
        </div>

        <div class="col-12">
            <div class="text-muted small mb-1">
                <i class="bi bi-file-text me-1"></i> Description
            </div>
            <div>{{ $club->description ?: 'No description provided.' }}</div>
        </div>

    </div>

    <hr>

    <div>
        <a href="{{ route('club_admin.club.show') }}"
           class="btn btn-primary">

            <i class="bi bi-gear me-2"></i>
            Manage Club

        </a>
    </div>

</div>

@endsection