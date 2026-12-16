@extends('layouts.member')

@section('title', 'Edit Profile')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Edit Profile</h2>
        <p class="text-muted">Update your personal account information.</p>
    </div>

    <div class="card p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('member.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $member->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Student ID</label>
                <input type="text"
                       class="form-control"
                       value="{{ $member->student_id }}"
                       disabled>
                <small class="text-muted">Student ID cannot be changed.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $member->email) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text"
                       name="phone_number"
                       class="form-control"
                       value="{{ old('phone_number', $member->phone_number) }}"
                       placeholder="Enter your phone number">
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Save Changes
                </button>

                <a href="{{ route('member.profile') }}"
                   class="btn btn-outline-secondary ms-2">
                    Cancel
                </a>
            </div>

        </form>
    </div>

@endsection