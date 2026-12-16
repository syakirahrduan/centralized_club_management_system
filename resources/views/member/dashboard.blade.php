@extends('layouts.member')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Welcome, {{ $member->name }}!</h2>
        <p class="text-muted">
            Welcome to your ClubHub Member Portal.
        </p>
    </div>

    <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3">My Account</h5>

        <p class="mb-2">
            <strong>Full Name:</strong> {{ $member->name }}
        </p>

        <p class="mb-2">
            <strong>Student ID:</strong> {{ $member->student_id }}
        </p>

        <p class="mb-0">
            <strong>Email:</strong> {{ $member->email }}
        </p>
    </div>

<div class="row g-3">

        <div class="col-md-6">
            <a href="{{ route('member.profile') }}" class="text-decoration-none text-dark d-block h-100">
                <div class="card p-4 h-100 club-card-hover">
                    <i class="bi bi-person-circle fs-2 text-success mb-2"></i>
                    <h5 class="fw-bold">My Profile</h5>
                    <p class="text-muted mb-0">
                        View and manage your personal information.
                    </p>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('member.clubs.my') }}" class="text-decoration-none text-dark d-block h-100">
                <div class="card p-4 h-100 club-card-hover">
                    <i class="bi bi-people fs-2 text-success mb-2"></i>
                    <h5 class="fw-bold">My Clubs</h5>
                    <p class="text-muted mb-0">
                        Access your club memberships in one place.
                    </p>
                </div>
            </a>
        </div>

    </div>

@endsection