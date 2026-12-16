
@extends('club-admin.layouts.app')

@section('title', 'Edit Club')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Club Information</h1>
        <p>Update your club's details below.</p>
    </div>
</div>

<div class="card">

    @if ($errors->any())
        <div style="color: #b42318; margin-bottom: 20px;">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('club_admin.club.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label>Club Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $club->name) }}"
                required
                style="width: 100%; padding: 10px; margin-top: 8px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label>Official Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $club->email) }}"
                required
                style="width: 100%; padding: 10px; margin-top: 8px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label>Category</label>
            <input
                type="text"
                name="category"
                value="{{ old('category', $club->category) }}"
                required
                style="width: 100%; padding: 10px; margin-top: 8px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label>Description</label>
            <textarea
                name="description"
                rows="5"
                style="width: 100%; padding: 10px; margin-top: 8px;"
            >{{ old('description', $club->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>

        <a href="{{ route('club_admin.club.show') }}"
           class="btn">
            Cancel
        </a>

    </form>

</div>

@endsection
