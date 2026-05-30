<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            overflow-x: hidden;
            background: #f8fafc;
        }

        .sidebar {
            height: 100vh;
            background: #0f172a;
            width: 260px;
            position: fixed;
            color: #fff;
            overflow-y: auto; /* ✅ SCROLL FIX */
        }

        .sidebar h4 {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #1e293b;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            margin: 4px 10px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1e293b;
            color: #fff;
        }

        .sidebar a.active {
            background: #2563eb;
            color: #fff;
        }

        .main {
            margin-left: 260px;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4>Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
        <i class="fa fa-image"></i> Banners
    </a>

    <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
        <i class="fa fa-envelope"></i> Contacts
    </a>

    <a href="{{ route('admin.counters.index') }}" class="{{ request()->routeIs('admin.counters.*') ? 'active' : '' }}">
        <i class="fa fa-chart-line"></i> Counters
    </a>

    <a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
        <i class="fa fa-circle-question"></i> FAQs
    </a>

    <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
        <i class="fa fa-bars"></i> Menus
    </a>

    <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
        <i class="fa fa-file"></i> Pages
    </a>

    <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
        <i class="fa fa-blog"></i> Posts
    </a>

    <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
        <i class="fa fa-gear"></i> Services
    </a>

    <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <i class="fa fa-sliders"></i> Settings
    </a>

    <a href="{{ route('admin.teams.index') }}" class="{{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
        <i class="fa fa-users"></i> Teams
    </a>

    <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
        <i class="fa fa-star"></i> Testimonials
    </a>

    <a href="{{ route('admin.mission-visions.index') }}" class="{{ request()->routeIs('admin.mission-visions.*') ? 'active' : '' }}">
        <i class="fa fa-bullseye"></i> Mission & Vision
    </a>
</div>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center px-4 py-3">
        <h5 class="mb-0">@yield('title')</h5>

        <div class="d-flex align-items-center gap-3">

            <div>
                <i class="fa fa-user me-1"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>

            {{-- ✅ FIXED LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-danger">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>