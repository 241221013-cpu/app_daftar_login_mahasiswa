<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(to right, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 400px;
            border-radius: 15px;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

    <div class="card p-4 shadow">
        <h4 class="text-center mb-3">Aplikasi Mahasiswa</h4>

        <div class="d-flex justify-content-center mb-3">
            <button class="btn btn-link" onclick="showLogin()">Login</button>
            <button class="btn btn-link" onclick="showRegister()">Register</button>
        </div>

        {{-- ALERT --}}
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- LOGIN --}}
        <form method="POST" action="/login" id="loginForm">
            @csrf
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>

        {{-- REGISTER --}}
        <form method="POST" action="/register" id="registerForm" class="hidden">
            @csrf
            <input type="text" name="name" class="form-control mb-2" placeholder="Nama" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button class="btn btn-success w-100">Register</button>
        </form>
    </div>

    <script>
        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
        }

        function showRegister() {
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
        }
    </script>

</body>

</html>
