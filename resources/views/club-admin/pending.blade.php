@extends('club-admin.layouts.app')

@section('title', 'Pending Approval')

@section('content')

<div class="page-header">
    <div>
        <h1>Application Pending</h1>
        <p>Your Club Admin application is currently under review.</p>
    </div>
</div>

<div class="card">
    <div style="text-align: center; padding: 40px 20px;">

        <div style="font-size: 50px; margin-bottom: 20px;">
            &#9203;
        </div>

        <h2>Waiting for Approval</h2>

        <p style="margin-top: 15px;">
            Your request to manage
            <strong>{{ Auth::user()->requested_club_name }}</strong>
            is pending System Admin approval.
        </p>

        <p style="margin-top: 10px; color: #777;">
            You will be able to access Club Management once
            your application has been approved.
        </p>

    </div>
</div>

@endsection
