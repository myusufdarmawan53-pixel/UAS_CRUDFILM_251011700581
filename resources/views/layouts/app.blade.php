<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pustakafilm - Katalog & Data Film Bioskop')</title>

    {{-- Memanggil CSS Bootstrap dan Toastr secara lokal (tanpa CDN) --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-mocca.css') }}">
    @stack('styles')
</head>

<body class="@yield('body_class', 'theme-mocca-body') d-flex flex-column min-vh-100">
    <header>
        @include('partials.header')
    </header>

    <main class="container flex-grow-1 mb-5">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Memanggil jQuery, Bootstrap Bundle, dan Toastr JS secara lokal (tanpa CDN) --}}
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>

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
