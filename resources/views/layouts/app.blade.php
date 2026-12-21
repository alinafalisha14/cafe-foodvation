<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $user = auth()->user();
        $role = $user->role ?? null;
        $isAdmin = in_array($role, ['admin', 'admin_resto'], true);
        $isCustomer = in_array($role, ['pelanggan', 'customer'], true);

        $roleLabel = $isAdmin
            ? 'Admin'
            : ($isCustomer ? 'Pelanggan' : 'Guest');

        $homeUrl = $isAdmin
            ? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'))
            : (Route::has('customer.home') ? route('customer.home') : url('/'));
    @endphp
    <title>@yield('title', 'FOODVATION ' . $roleLabel)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --fv-forest: #36622B;
            --fv-deep: #0C6520;
            --fv-leaf: #729D39;
            --fv-gold: #F1C93B;
            --fv-bg: #F5F7F3;
        }

        body {
            background-color: var(--fv-bg);
            color: #1f2924;
        }

        .fv-navbar {
            background: linear-gradient(90deg, var(--fv-deep), var(--fv-forest));
            border-bottom: 3px solid var(--fv-gold);
        }

        .fv-badge {
            background-color: var(--fv-gold);
            color: #1b2618;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
        }

        .nav-pills .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .nav-pills .nav-link:hover,
        .nav-pills .nav-link.active {
            background-color: rgba(241, 201, 59, 0.18);
            color: #fff;
            border: 1px solid rgba(241, 201, 59, 0.55);
        }

        .fv-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(12, 101, 32, 0.06);
            overflow: hidden;
        }

        .fv-card-header {
            background-color: #fff;
            border-bottom: 1px solid #e7ece3;
            padding: 1rem 1.25rem;
        }

        .btn-fv {
            background-color: var(--fv-forest);
            border-color: var(--fv-forest);
            color: #fff;
        }

        .btn-fv:hover {
            background-color: var(--fv-deep);
            border-color: var(--fv-deep);
            color: #fff;
        }

        .table-fv thead th {
            background-color: #eef3ea;
            color: #1f2924;
            font-weight: 600;
            border-bottom-width: 1px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fv-navbar navbar-dark py-3 mb-4">
        <div class="container">
            <div class="d-flex align-items-center gap-2 me-4">
                <a class="navbar-brand fw-bold mb-0" href="{{ $homeUrl }}">
                    FOODVATION
                </a>
                <span class="fv-badge">{{ $roleLabel }}</span>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fvNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="fvNav">
                <ul class="nav nav-pills me-auto gap-1 my-2 my-lg-0">
                    @if ($isAdmin)
                        @if (Route::has('dashboard'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                        @endif
                        @if (Route::has('menus.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}" href="{{ route('menus.index') }}">Menus</a>
                            </li>
                        @endif
                        @if (Route::has('rooms.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">Rooms</a>
                            </li>
                        @endif
                        @if (Route::has('kelola-mejas.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kelola-mejas.*') ? 'active' : '' }}" href="{{ route('kelola-mejas.index') }}">Kelola Meja</a>
                            </li>
                        @endif
                    @elseif ($isCustomer)
                        @if (Route::has('customer.home'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.home') ? 'active' : '' }}" href="{{ route('customer.home') }}">Home</a>
                            </li>
                        @endif
                        @if (Route::has('bookings.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Booking</a>
                            </li>
                        @endif
                        @if (Route::has('favorites.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('favorites.*') ? 'active' : '' }}" href="{{ route('favorites.index') }}">Favorit</a>
                            </li>
                        @endif
                        @if (Route::has('reviews.index'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}">Review</a>
                            </li>
                        @endif
                    @endif
                </ul>

                @auth
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-white-50 small d-none d-lg-inline">{{ $user->name }}</span>
                        @if (Route::has('logout'))
                            <form action="{{ route('logout') }}" method="POST" class="d-flex mb-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning fw-semibold">Logout</button>
                            </form>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if ($message = session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>