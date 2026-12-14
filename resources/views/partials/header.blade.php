{{-- Navigasi Utama Frontend (Tema Mocca, Coklat & Kuning) --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-mocca shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
            <span class="brand-mark-badge">PF</span>
            <span>Pustakafilm</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('films.catalog') }}" class="nav-link {{ request()->routeIs('films.catalog') || request()->routeIs('films.show') ? 'active fw-bold' : '' }}">Movie</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active fw-bold' : '' }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}">About</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') || request()->routeIs('user.*') ? 'active fw-bold' : '' }}">Dashboard</a>
                </li>
                @auth
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm fw-semibold px-3">Logout</a>
                    </li>
                @else
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-theme-yellow btn-sm px-3 {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
