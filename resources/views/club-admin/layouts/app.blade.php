
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Club Admin') | ClubHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #F6F7F2;
            color: #263B32;
        }

        /* Main Layout */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #344F43;
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }

        .logo {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .logo span {
            color: #C6D7C4;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #D1DDD3;
            margin-bottom: 38px;
        }

        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #B8C9BA;
            margin-bottom: 14px;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 8px;
        }

        .nav-menu a {
            display: block;
            text-decoration: none;
            color: #E1E9E1;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover {
            background-color: #496657;
            color: white;
        }

        .nav-menu a.active {
            background-color: #DCE8D9;
            color: #344F43;
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #607568;
            padding-top: 20px;
        }

        .sidebar-bottom p {
            font-size: 13px;
            margin-bottom: 12px;
            color: #DCE8D9;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid #AABBAE;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background-color: #496657;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        /* Top Navbar */
        .topbar {
            height: 75px;
            background-color: #FFFFFF;
            border-bottom: 1px solid #E6EAE2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-title {
            font-size: 19px;
            font-weight: 600;
        }

        .user-info {
            font-size: 13px;
            color: #617267;
        }

        /* Page Content */
        .content {
            padding: 35px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
                padding: 22px 14px;
            }

            .main-content {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app-container">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">Club<span>Hub.</span></div>
        <p class="sidebar-subtitle">Club Admin Portal</p>

        <p class="nav-label">Main Menu</p>

        
        <ul class="nav-menu">

            {{-- Dashboard: Available to all Club Admins --}}
            <li>
                <a href="{{ route('club_admin.dashboard') }}"
                class="{{ request()->routeIs('club_admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            {{-- Additional menus: Active Club Admins only --}}
            @if (Auth::check() && Auth::user()->role === 'club_admin' && Auth::user()->status === 'active')

                <li>
                    <a href="{{ route('club_admin.club.show') }}"
                    class="{{ request()->routeIs('club_admin.club.*') ? 'active' : '' }}">
                        Club Details
                    </a>
                </li>

                <li>
                    <a href="{{ url('/club-admin/members') }}"
                    class="{{ request()->is('club-admin/members*') ? 'active' : '' }}">
                        Member Approvals
                    </a>
                </li>

            @endif

        </ul>


        <div class="sidebar-bottom">

            <p>
                Logged in as:
                <strong>{{ Auth::user()->name ?? 'Club Admin' }}</strong>
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    Log Out
                </button>
            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">
            <h2 class="page-title">@yield('page-heading', 'Dashboard')</h2>

            <div class="user-info">
                Club Admin Portal
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
