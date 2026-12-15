<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - Toko Kelontong</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
<main class="login-page">
    <form method="post" action="{{ route('daftar') }}" class="login-card login-card--daftar">
        @csrf

        <div class="login-brand login-brand--kecil">
            <span class="login-logo" aria-hidden="true"><i class="bi bi-person-plus"></i></span>
            <h1>Buat Akun</h1>
            <p class="login-sub">Toko Kelontong</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="login-pilih" role="radiogroup" aria-label="Daftar sebagai">
            <label><input type="radio" name="jenis" value="pembeli" @checked(old('jenis', 'pembeli') === 'pembeli')><span><i class="bi bi-bag-heart"></i> Pembeli</span></label>
            <label><input type="radio" name="jenis" value="kasir" @checked(old('jenis') === 'kasir')><span><i class="bi bi-person-badge"></i> Kasir</span></label>
        </div>

        <div class="login-field">
            <label class="visually-hidden" for="nama_user">Nama</label>
            <i class="bi bi-person login-ikon" aria-hidden="true"></i>
            <input type="text" id="nama_user" name="nama_user" value="{{ old('nama_user') }}" placeholder="Nama lengkap" maxlength="100" autocomplete="name" required>
        </div>

        <div class="login-field">
            <label class="visually-hidden" for="email">Email</label>
            <i class="bi bi-envelope login-ikon" aria-hidden="true"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" maxlength="100" autocomplete="username" required>
        </div>

        <div data-untuk="pembeli">
            <div class="login-field">
                <label class="visually-hidden" for="no_hp">No HP</label>
                <i class="bi bi-telephone login-ikon" aria-hidden="true"></i>
                <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="No HP" maxlength="20" autocomplete="tel">
            </div>
            <div class="login-field">
                <label class="visually-hidden" for="alamat">Alamat</label>
                <i class="bi bi-geo-alt login-ikon" aria-hidden="true"></i>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat" maxlength="255" autocomplete="street-address">
            </div>
        </div>

        <div class="login-field">
            <label class="visually-hidden" for="password">Password</label>
            <i class="bi bi-lock login-ikon" aria-hidden="true"></i>
            <input type="password" id="password" name="password" placeholder="Password (minimal 6 karakter)" minlength="6" autocomplete="new-password" required>
        </div>

        <div class="login-field">
            <label class="visually-hidden" for="password_confirmation">Ulangi password</label>
            <i class="bi bi-lock-fill login-ikon" aria-hidden="true"></i>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" minlength="6" autocomplete="new-password" required>
        </div>

        <p class="login-catatan" data-untuk="pembeli">Nama, No HP, dan alamat Anda disimpan sebagai data pelanggan toko.</p>
        <p class="login-catatan" data-untuk="kasir" hidden>Akun kasir baru bisa dipakai setelah diaktifkan admin.</p>

        <button type="submit" class="login-tombol"><i class="bi bi-person-check" aria-hidden="true"></i> Daftar</button>

        <p class="login-daftar">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </form>
</main>

<script>
(function () {
    var pilihan = document.querySelectorAll('input[name="jenis"]');
    function atur() {
        var jenis = document.querySelector('input[name="jenis"]:checked').value;
        document.querySelectorAll('[data-untuk]').forEach(function (blok) {
            var tampil = blok.dataset.untuk === jenis;
            blok.hidden = !tampil;
            blok.querySelectorAll('input').forEach(function (i) { i.disabled = !tampil; i.required = tampil; });
        });
    }
    pilihan.forEach(function (p) { p.addEventListener('change', atur); });
    atur();
})();
</script>
</body>
</html>
