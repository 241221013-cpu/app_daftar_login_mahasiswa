@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(120deg, #1cc88a, #4e73df);
            min-height: 100vh;
        }
    </style>

    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">
        <div class="col-md-6">
            <div class="card login-card">
                <div class="card-body p-4">

                    <h3 class="text-center fw-bold mb-3">📝 Register Akun</h3>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <input type="text" class="form-control" name="name" placeholder="Nama Lengkap" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Password" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" name="password_confirmation"
                                placeholder="Konfirmasi Password" required>
                        </div>

                        <button class="btn btn-success w-100 py-2">
                            Daftar
                        </button>

                        <div class="text-center mt-3">
                            <small>
                                Sudah punya akun?
                                <a href="{{ route('login') }}">Login</a>
                            </small>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
