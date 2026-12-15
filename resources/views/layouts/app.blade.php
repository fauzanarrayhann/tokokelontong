@php
    $nama = \App\Models\Pengaturan::value('nama_toko') ?? 'Toko Kelontong';
    $pengguna = auth()->user();
    $staf = $pengguna->can('staf');
    $batas = \App\Models\Barang::STOK_MENIPIS;
    $menipis = $staf ? \App\Models\Barang::where('stok', '<', $batas)->orderBy('stok')->limit(5)->get() : collect();
    $jmlMenipis = $staf ? \App\Models\Barang::where('stok', '<', $batas)->count() : 0;
    $peran = ['admin' => 'Admin', 'kasir' => 'Kasir', 'pembeli' => 'Pembeli'][$pengguna->level_user] ?? ucfirst($pengguna->level_user);
    $cariAksi = trim($__env->yieldContent('cari_aksi')) ?: ($staf ? route('barang.index') : route('toko.index'));
    $cariHint = trim($__env->yieldContent('cari_hint')) ?: ($staf ? 'Cari barang, kode, atau kategori...' : 'Cari nama barang...');
    $warna = 'av-'.($pengguna->id_user % 5);
    $inisial = strtoupper(mb_substr($pengguna->nama_user, 0, 1));
    $menu = [
        'dashboard' => ['grid', 'Dashboard', 'staf'],
        'penjualan' => ['file-earmark-text', 'Penjualan', 'staf'],
        'pembelian' => ['cart', 'Pembelian', 'admin'],
        'barang' => ['archive', 'Data Barang', 'staf'],
        'laporan' => ['file-earmark-bar-graph', 'Laporan', 'admin'],
        'pengaturan' => ['gear', 'Pengaturan', 'admin'],
        'user' => ['people', 'Manajemen User', 'admin'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $nama }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="app">
<aside class="sisi">
    <div class="sisi-merk">
        <span class="sisi-logo"><i class="bi bi-cart-check"></i></span>
        <div><b>{{ $nama }}</b><small>{{ $staf ? 'Sistem Kasir' : 'Belanja' }}</small></div>
    </div>
    <nav class="sisi-menu">
        @if ($staf)
            @foreach ($menu as $k => [$ikon, $label, $izin])
                @if ($pengguna->can($izin))
                <a href="{{ route($k === 'dashboard' ? $k : $k.'.index') }}" class="{{ request()->routeIs($k, $k.'.*') ? 'aktif' : '' }}"><i class="bi bi-{{ $ikon }}"></i> {{ $label }}</a>
                @endif
            @endforeach
        @else
            <a href="{{ route('toko.index') }}" class="{{ request()->routeIs('toko.index') ? 'aktif' : '' }}"><i class="bi bi-shop"></i> Belanja</a>
            <a href="{{ route('toko.riwayat') }}" class="{{ request()->routeIs('toko.riwayat') ? 'aktif' : '' }}"><i class="bi bi-receipt"></i> Riwayat Belanja</a>
        @endif
    </nav>
    <div class="sisi-user">
        <div class="nama"><span class="avatar {{ $warna }}">{{ $inisial }}</span><span>{{ $peran }} - {{ $pengguna->nama_user }}</span></div>
        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button></form>
    </div>
</aside>
<div class="tirai" onclick="document.body.classList.remove('menu-buka')"></div>

<div class="utama">
    <header class="atas tanpa-cetak">
        <button type="button" class="ikon-btn tombol-menu" aria-label="Buka menu" onclick="document.body.classList.add('menu-buka')"><i class="bi bi-list"></i></button>
        <div class="remah">@yield('bagian', $nama)<span>/</span><b>@yield('halaman', 'Beranda')</b></div>
        <form class="cari" method="get" action="{{ $cariAksi }}" role="search">
            <i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $cariHint }}" aria-label="Cari">
        </form>
        <div class="atas-kanan">
            @if ($staf)
            <div class="dropdown">
                <button type="button" class="ikon-btn" data-bs-toggle="dropdown" aria-label="Notifikasi"><i class="bi bi-bell"></i>@if ($jmlMenipis)<span class="titik-merah"></span>@endif</button>
                <div class="dropdown-menu dropdown-menu-end p-0" style="width:300px">
                    <div class="px-3 py-2 border-bottom fw-semibold">Notifikasi stok</div>
                    @forelse ($menipis as $m)
                    <a class="dropdown-item d-flex justify-content-between gap-2 py-2" href="{{ route('barang.edit', $m->id_barang) }}"><span>{{ $m->nama_barang }}</span><span class="lencana {{ $m->stok <= 0 ? 'l-merah' : 'l-kuning' }}">{{ $m->stok <= 0 ? 'Habis' : 'Sisa '.$m->stok }}</span></a>
                    @empty
                    <div class="px-3 py-3 text-muted small">Tidak ada peringatan. Semua stok aman.</div>
                    @endforelse
                    @if ($jmlMenipis > 5)<div class="px-3 py-2 border-top small text-muted">dan {{ $jmlMenipis - 5 }} barang lainnya...</div>@endif
                </div>
            </div>
            @endif
            <span class="chip chip-tgl"><i class="bi bi-calendar3"></i> {{ now()->locale('id')->translatedFormat('l, j M Y') }}</span>
            <div class="dropdown">
                <button type="button" class="pengguna-btn" data-bs-toggle="dropdown"><span class="avatar avatar-lg {{ $warna }}">{{ $inisial }}</span><span class="d-none d-md-inline">{{ $pengguna->nama_user }}</span><i class="bi bi-chevron-down small"></i></button>
                <div class="dropdown-menu dropdown-menu-end">
                    @if ($pengguna->can('admin'))<a class="dropdown-item" href="{{ route('pengaturan.index') }}"><i class="bi bi-gear me-2"></i>Pengaturan</a>@endif
                    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form>
                </div>
            </div>
        </div>
    </header>

    <main class="isi">
        @if (session('sukses'))<div class="alert alert-success d-flex align-items-center gap-2 tanpa-cetak"><i class="bi bi-check-circle-fill"></i><span>{{ session('sukses') }}</span></div>@endif
        @if ($errors->any())<div class="alert alert-danger d-flex align-items-center gap-2 tanpa-cetak"><i class="bi bi-exclamation-triangle-fill"></i><span>{{ $errors->first() }}</span></div>@endif
        @yield('isi')
    </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if ($staf)
<script>document.addEventListener('keydown', function (e) { if (e.key === 'F2') { e.preventDefault(); location.href = @json(route('penjualan.create')); } });</script>
@endif
@stack('skrip')
</body>
</html>
