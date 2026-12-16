@extends('club-admin.layouts.app')

@section('title', 'Application Rejected')

@section('content')

<div class="page-header">
    <div>
        <h1>Application Status</h1>
        <p>Information about your Club Admin application.</p>
    </div>
</div>

<div class="card">
    <div style="text-align: center; padding: 40px 20px;">

        <div style="font-size: 50px; margin-bottom: 20px;">
            &#10060;
        </div>

        <h2>Application Rejected</h2>

        <p style="margin-top: 15px;">
            Unfortunately, your request to manage
            <strong>{{ Auth::user()->requested_club_name }}</strong>
            has been declined by the System Admin.
        </p>

        <p style="margin-top: 10px; color: #777;">
            Please contact the System Admin if you need
            further clarification regarding your application.
        </p>

    </div>
</div>

@endsection
