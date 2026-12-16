@extends('club-admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="card">
    <h2>{{ $club->name }}</h2>
    <p>Welcome to your Club Management Portal.</p>

    <div class="club-details">
        <p><strong>Category:</strong> {{ $club->category }}</p>
        <p><strong>Email:</strong> {{ $club->email }}</p>
        <p><strong>Status:</strong> {{ ucfirst($club->status) }}</p>
    </div>
</div>

@endsection
