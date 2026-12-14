@extends('layouts.app')

@section('title', 'Login - Pustakafilm')
@section('body_class', 'theme-mocca-body login-lobby-page')

@section('content')
<div class="row justify-content-center align-items-center py-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow p-4 login-card-mocca">
            <div class="text-center mb-2">
                <h3 class="card-title text-pf-brown mb-1 fw-bold">Login Pustakafilm</h3>
            </div>
            <p class="text-center text-muted small mb-4">Masuk dengan akun Admin atau User </p>
            <div class="card-body p-0">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-pf-brown">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Masukkan email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-pf-brown">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Login</button>
                </form>

                <hr class="my-3">
                <div class="small text-muted demo-box-mocca">
                    <div class="fw-bold text-dark mb-1">Akun Demo:</div>
                    <div class="mb-1">Admin: <code>admin@pustakafilm.com</code> / <code>admin</code></div>
                    <div class="mb-2">User: <code>user@pustakafilm.com</code> / <code>user</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.btn-fill-demo').on('click', function () {
            $('#email').val($(this).data('email'));
            $('#password').val($(this).data('password'));
        });
    });
</script>
@endpush
