@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(120deg, #4e73df, #1cc88a);
            min-height: 100vh;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .2);
        }

        .form-control {
            border-radius: 10px;
            padding-left: 40px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
    </style>

    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">
        <div class="col-md-5">
            <div class="card login-card">
                <div class="card-body p-4">

                    <h3 class="text-center mb-3 fw-bold">🔐 Login Sistem</h3>
                    <p class="text-center text-muted mb-4">
                        Sistem Informasi Mahasiswa
                    </p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- EMAIL -->
                        <div class="mb-3 position-relative">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" class="form-control" name="email" placeholder="Email" required
                                autofocus>
                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-3 position-relative">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-control" name="password" placeholder="Password" required>
                        </div>

                        <!-- REMEMBER -->
                        <div class="mb-3">
                            <input type="checkbox" name="remember">
                            <label>Ingat Saya</label>
                        </div>

                        <!-- BUTTON -->
                        <button class="btn btn-primary w-100 py-2">
                            Login
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        </div>

                        <div class="text-center mt-2">
                            <small>Belum punya akun?
                                <a href="{{ route('register') }}">Daftar</a>
                            </small>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
