<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="api-token" content="{{ session('api_token') }}">
    <title>@yield('title', 'Dashboard') - Pustakafilm</title>

    {{-- Semua CSS dan JS dipanggil secara LOKAL dari folder public/ (tanpa CDN) --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-mocca.css') }}">

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        const API_TOKEN = @json(session('api_token'));
    </script>

    <style>
        .admin-sidebar {
            width: 250px;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            z-index: 1000;
        }

        .admin-sidebar .nav-link {
            padding: 10px 16px;
        }

        .admin-content {
            margin-left: 250px;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .admin-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="theme-mocca-dashboard">
    @php
        $currentUser = Auth::user();
        $isAdmin = $currentUser && $currentUser->isAdmin();
    @endphp

    {{-- Sidebar Menu Dashboard (tema Coklat Espresso, Mocca & Kuning) --}}
    <div class="admin-sidebar sidebar-mocca shadow">
        <h4 class="text-center fw-bold pb-3 mb-3 sidebar-title">
            {{ $isAdmin ? 'Admin Pustakafilm' : 'User Pustakafilm' }}
        </h4>

        <ul class="nav flex-column">
            @if ($isAdmin)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}" href="{{ route('admin.films.index') }}">
                        Data Film
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}" href="{{ route('admin.artikel.index') }}">
                        Artikel / Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        Kelola Users
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                        Ubah Profil
                    </a>
                </li>
            @endif

            <li class="nav-item border-top border-secondary border-opacity-50 mt-2 pt-2">
                <a class="nav-link nav-link-website" href="{{ route('home') }}">
                    Lihat Website
                </a>
            </li>
            <li>
                <div class="p-3 border-top border-secondary border-opacity-50">
                    <a href="{{ route('logout') }}" class="btn btn-danger w-100 fw-semibold">Logout</a>
                </div>
            </li>
        </ul>
    </div>

    {{-- Konten Utama Dashboard --}}
    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded shadow-sm dashboard-topbar-mocca">
            <h4 class="mb-0 fw-bold text-dark">
                @yield('header_title', $isAdmin ? 'Admin Dashboard' : 'User Dashboard')
            </h4>
            <span class="text-muted">
                Halo, <strong>{{ $currentUser->name }}</strong>!
                <span class="badge {{ $isAdmin ? 'badge-status-hits' : 'badge-status-tayang' }} text-uppercase ms-1">{{ $currentUser->role }}</span>
            </span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: "3500"
        };

        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        @endif
    </script>

    @stack('scripts')
</body>

</html>
