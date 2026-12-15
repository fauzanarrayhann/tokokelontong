<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Toko Kelontong</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
<main class="login-page">
    <form method="post" action="{{ route('login') }}" class="login-card">
        @csrf

        <div class="login-brand">
            <span class="login-logo" aria-hidden="true"><i class="bi bi-cart-check"></i></span>
            <h1>Toko Kelontong</h1>
            <p class="login-sub">Sistem Kasir</p>
        </div>

        @if (session('sukses'))
            <div class="alert alert-success py-2 small" role="alert">{{ session('sukses') }}</div>
        @endif

        @error('email')
            <div class="alert alert-danger py-2 small" role="alert">{{ $message }}</div>
        @enderror

        <div class="login-field">
            <label class="visually-hidden" for="email">Email</label>
            <i class="bi bi-envelope login-ikon" aria-hidden="true"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="Email" autocomplete="username" required autofocus>
        </div>

        <div class="login-field">
            <label class="visually-hidden" for="password">Password</label>
            <i class="bi bi-lock login-ikon" aria-hidden="true"></i>
            <input type="password" id="password" name="password"
                   placeholder="Password" autocomplete="current-password" required>
            <button type="button" class="login-mata" id="tombolMata"
                    aria-label="Tampilkan password" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>

        <button type="submit" class="login-tombol">
            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login
        </button>

        <p class="login-daftar">Belum punya akun? <a href="{{ route('daftar') }}">Klik di sini</a></p>
    </form>
</main>

<script>
(function () {
    var tombol = document.getElementById('tombolMata');
    var input = document.getElementById('password');
    tombol.addEventListener('click', function () {
        var tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
        tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        tombol.firstElementChild.className = 'bi ' + (tampil ? 'bi-eye-slash' : 'bi-eye');
    });
})();
</script>
</body>
</html>
