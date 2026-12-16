
@extends('club-admin.layouts.app')

@section('title', 'Club Details')

@section('content')

<div class="page-header">
    <div>
        <h1>Club Management</h1>
        <p>View and manage your club information.</p>
    </div>
</div>

@if(session('success'))
    <div class="card">
        <p style="color: green;">
            {{ session('success') }}
        </p>
    </div>
@endif

<div class="card">

    <h2>{{ $club->name }}</h2>

    <div class="club-details">

        <p>
            <strong>Club Name:</strong>
            {{ $club->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $club->email }}
        </p>

        <p>
            <strong>Category:</strong>
            {{ $club->category }}
        </p>

        <p>
            <strong>Description:</strong>
            {{ $club->description ?? 'No description available.' }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($club->status) }}
        </p>

    </div>

    
    <div style="margin-top: 25px; display: flex; gap: 10px;">

        <a href="{{ route('club_admin.club.edit') }}"
        class="btn btn-primary">
            Edit Club Information
        </a>

        <form action="{{ route('club_admin.club.destroy') }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to delete this club? This action cannot be undone.');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    style="background: #dc3545; color: white; padding: 10px 18px; border: none; border-radius: 6px; cursor: pointer;">
                Delete Club
            </button>

        </form>

    </div>


</div>

@endsection
