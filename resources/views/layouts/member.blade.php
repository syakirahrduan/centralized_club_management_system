<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ClubHub - @yield('title', 'Member Portal')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        .sidebar {
            height: 100vh;
            background:
                radial-gradient(circle at 22% 7%, rgba(88,149,128,.96), transparent 36%),
                linear-gradient(175deg, #13544d 0%, #0b3833 45%, #06211e 100%);
            padding-top: 22px;
            color: white;
            position: fixed;
            width: 265px;
            box-shadow: 4px 0 20px rgba(6,33,30,.08);
            z-index: 1030;
        }

        .sidebar-eyebrow {
            color: #dbb03c;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 0 22px;
            margin-bottom: 10px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 11px 20px;
            display: flex;
            align-items: center;
            font-size: .93rem;
            margin: 3px 12px;
            border-radius: 10px;
            transition: .2s;
        }

        .sidebar a:hover {
            color: white;
            background-color: rgba(255,255,255,.08);
        }

        .sidebar a.active {
            color: white;
            background-color: rgba(13,148,136,.28);
            border-left: 3px solid #dbb03c;
            font-weight: 600;
        }

        .sidebar a.active i {
            color: #dbb03c;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .member-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(219,176,60,.18);
            border: 1.5px solid #dbb03c;
            color: #dbb03c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .btn-logout {
            border: 1px solid rgba(255,255,255,.2);
            color: #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .btn-logout:hover {
            background-color: rgba(239,68,68,.18);
            color: white;
        }

        .main-content {
            margin-left: 265px;
            padding: 32px;
            min-height: 100vh;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15,23,42,.03);
        }

        .btn-primary {
            background-color: #0d9488;
            border-color: #0d9488;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #0f766e;
            border-color: #0f766e;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>

<div class="sidebar d-flex flex-column">

    <div class="px-4 mb-3">
        <img src="{{ asset('images/clubhublogo.png') }}"
             alt="ClubHub Logo"
             style="height:60px; max-width:200px; object-fit:contain;">
    </div>

    <div class="sidebar-eyebrow">Member Portal</div>

    <a href="{{ route('member.dashboard') }}"
       class="{{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="{{ route('member.profile') }}"
   class="{{ request()->routeIs('member.profile') ? 'active' : '' }}">
    <i class="bi bi-person-circle me-2"></i> My Profile
    </a>

    <a href="{{ route('member.clubs') }}"
        class="{{ request()->routeIs('member.clubs') ? 'active' : '' }}">
    <i class="bi bi-people me-2"></i> My Clubs
    </a>

    <div class="mt-auto p-4 sidebar-footer">

        <div class="d-flex align-items-center mb-3">

            <div class="member-avatar me-2">
                {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
            </div>

            <div class="overflow-hidden">
                <div class="fw-bold text-truncate">
                    {{ auth()->user()->name }}
                </div>
                <div style="font-size:.72rem; color:#dbb03c;">
                    Member
                </div>
            </div>

        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout w-100 text-start">
                <i class="bi bi-box-arrow-right me-2"></i> Log out
            </button>
        </form>

    </div>
</div>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>