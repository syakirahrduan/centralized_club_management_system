@extends('club-admin.layouts.app')

@section('title', 'Edit Club')

@section('content')

<!-- Page Header -->
<div class="mb-4">
    <div class="fw-bold text-uppercase mb-1"
         style="color: #0d9488; font-size: 0.78rem; letter-spacing: 1px;">
        Club Management
    </div>

    <h2 class="fw-bold m-0" style="font-size: 2rem;">
        Edit Club Information
    </h2>

    <p class="text-muted mt-1">
        Update and maintain your assigned club information.
    </p>
</div>

<!-- Edit Form Card -->
<div class="card">

    <div class="d-flex align-items-center gap-3 mb-3">

        <div class="rounded-3 d-flex align-items-center justify-content-center"
             style="background: #ecfdf5;
                    color: #0d9488;
                    width: 55px;
                    height: 55px;
                    flex-shrink: 0;">

            <i class="bi bi-pencil-square fs-3"></i>

        </div>

        <div>
            <h4 class="fw-bold mb-1">Club Information</h4>
            <span class="text-muted">
                Fields marked with * are required.
            </span>
        </div>

    </div>

    <hr>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">

            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Please fix the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <!-- Update Club Form -->
    <form action="{{ route('club_admin.club.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4 my-1">

            <!-- Club Name -->
            <div class="col-md-6">

                <label for="name" class="form-label fw-semibold">
                    Club Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $club->name) }}"
                    maxlength="255"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Category -->
            <div class="col-md-6">

                <label for="category" class="form-label fw-semibold">
                    Category <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    class="form-control @error('category') is-invalid @enderror"
                    value="{{ old('category', $club->category) }}"
                    maxlength="255"
                    required
                >

                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Official Email -->
            <div class="col-12">

                <label for="email" class="form-label fw-semibold">
                    Official Email <span class="text-danger">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $club->email) }}"
                    maxlength="255"
                    required
                >

                <div class="form-text">
                    Enter the official contact email for your club.
                </div>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Description -->
            <div class="col-12">

                <label for="description" class="form-label fw-semibold">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Enter a brief description of your club."
                >{{ old('description', $club->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <hr class="my-4">

        <!-- Form Actions -->
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>
                Save Changes
            </button>

            <a href="{{ route('club_admin.club.show') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-2"></i>
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection