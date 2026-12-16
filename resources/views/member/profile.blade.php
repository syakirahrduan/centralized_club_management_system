@extends('layouts.member')

@section('title', 'My Profile')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">My Profile</h2>
        <p class="text-muted">View your personal account information.</p>
    </div>

    <div class="card p-4">
        <div class="d-flex align-items-center mb-4">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3"
                 style="width: 65px; height: 65px; font-size: 24px; font-weight: bold;">
                {{ strtoupper(substr($member->name, 0, 1)) }}
            </div>

            <div>
                <h5 class="fw-bold mb-1">{{ $member->name }}</h5>
                <span class="badge bg-success">Member</span>
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4 text-muted">Full Name</div>
            <div class="col-md-8 fw-semibold">{{ $member->name }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 text-muted">Student ID</div>
            <div class="col-md-8 fw-semibold">{{ $member->student_id }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 text-muted">Email Address</div>
            <div class="col-md-8 fw-semibold">{{ $member->email }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 text-muted">Phone Number</div>
            <div class="col-md-8 fw-semibold">
                {{ $member->phone_number ?? 'Not provided' }}
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('member.profile.edit') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit Profile
            </a>
        </div>

    </div>

    <!-- Delete Account Section -->
<div class="card p-4 mt-4 border-danger">
    <h5 class="fw-bold text-danger">
        <i class="bi bi-exclamation-triangle me-2"></i>Delete Account
    </h5>

    <p class="text-muted">
        Deleting your account is permanent. Your account and associated
        club membership records will be removed.
    </p>

    <form action="{{ route('member.profile.destroy') }}" method="POST"
          onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
        @csrf
        @method('DELETE')

        <div class="mb-3">
            <label class="form-label fw-semibold">Enter Your Current Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter your password"
                   required>
        </div>

        @error('password')
            <div class="text-danger mb-3">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash me-2"></i>Delete My Account
        </button>
    </form>
</div>
@endsection