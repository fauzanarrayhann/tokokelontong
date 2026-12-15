@extends('layouts.app')
@section('bagian', 'Dashboard')
@section('halaman', 'Ringkasan Toko')
@section('isi')
@php
    $maks = max($spark) ?: 1;
    $titik = [];
    foreach ($spark as $i => $v) $titik[] = round($i * (80 / 6), 1).','.round(25 - ($v / $maks) * 22, 1);
    $maksJam = max($jam) ?: 1;
@endphp
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Dashboard Kasir</h1>
        <p class="sub-halaman">Selamat datang kembali, {{ auth()->user()->nama_user }}. Berikut ringkasan performa toko: {{ strtolower($opsi[$periode]) }}.</p>
    </div>
    <div class="aksi-halaman tanpa-cetak">
        <form method="get">
            <select name="periode" class="form-select pilih" onchange="this.form.submit()" aria-label="Periode">
                @foreach ($opsi as $k => $label)<option value="{{ $k }}" @selected($periode === $k)>{{ $label }}</option>@endforeach
            </select>
        </form>
        <button type="button" class="btn btn-garis" onclick="window.print()"><i class="bi bi-download"></i> Unduh Ringkasan</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="kartu stat">
        <div class="stat-ikon ik-hijau"><i class="bi bi-cart3"></i></div>
        <div class="stat-nilai">Rp {{ number_format($total, 0, ',', '.') }}</div>
        <div class="stat-ket">
            @if ($banding === null)Belum ada pembanding
            @else<span class="{{ $banding >= 0 ? 'naik' : 'turun' }}">{{ $banding >= 0 ? '+' : '' }}{{ str_replace('.', ',', $banding) }}%</span> vs {{ $bandingKe }}@endif
        </div>
        <div class="stat-kaki"><span>Total Penjualan</span>
            <svg viewBox="0 0 80 28" width="80" height="28" aria-hidden="true"><polyline points="{{ implode(' ', $titik) }}" fill="none" stroke="#22a06b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat">
        <div class="stat-ikon ik-biru"><i class="bi bi-box-seam"></i></div>
        <div class="stat-nilai">{{ $jmlBarang }} Produk</div>
        <div class="stat-ket">{{ $jmlMenipis }} Stok Menipis</div>
        <div class="stat-kaki"><a href="{{ route('barang.index') }}">Total Barang</a></div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat">
        <div class="stat-ikon ik-kuning"><i class="bi bi-credit-card"></i></div>
        <div class="stat-nilai">{{ $jmlTrx }} Transaksi</div>
        <div class="stat-ket">Rata-rata Rp {{ number_format($rataTrx, 0, ',', '.') }}/trx</div>
        <div class="stat-kaki"><span>{{ $periode === 'hari' ? 'Transaksi Hari Ini' : 'Transaksi '.$opsi[$periode] }}</span></div>
    </div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat">
        <div class="stat-ikon ik-ungu"><i class="bi bi-people"></i></div>
        <div class="stat-nilai">{{ $jmlUser }} Pengguna</div>
        <div class="stat-ket">{{ $kasirAktif }} Kasir Aktif</div>
        <div class="stat-kaki"><span>Total User</span></div>
    </div></div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="kartu kartu-pad">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div><h2 class="judul-kartu">Transaksi Terbaru</h2><span class="lencana l-abu">Real-time update</span></div>
                <div class="d-flex gap-2 tanpa-cetak">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-garis btn-sm">Lihat Semua</a>
                    <form method="get" action="{{ route('penjualan.index') }}" class="saring"><div class="cari-kecil"><i class="bi bi-search"></i><input name="q" class="isian" placeholder="Search" aria-label="Cari transaksi"></div></form>
                </div>
            </div>
            <div class="kotak-tabel gulir"><table class="tabel">
                <thead><tr><th>No</th><th>Kode Transaksi</th><th>Tanggal &amp; Waktu</th><th>Kasir</th><th>Total</th><th>Status</th><th class="kanan">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $t)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $t->kode_transaksi }}</td>
                    <td>{{ $t->tanggal->format('d/m/Y') }}{{ $t->waktu ? ' • '.substr($t->waktu, 0, 5) : '' }}</td>
                    <td>{{ $t->user->nama_user ?? '-' }}</td><td><b>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</b></td>
                    <td><span class="lencana l-hijau">Sukses</span></td>
                    <td><div class="aksi"><a class="btn btn-garis btn-sm" href="{{ route('penjualan.show', $t->id_transaksi) }}"><i class="bi bi-eye"></i> Detail</a></div></td></tr>
                @empty
                <tr><td colspan="7" class="kosong">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="kartu kartu-pad mb-3">
            <h2 class="judul-kartu mb-3">Aktivitas Cepat &amp; Peringatan Stok</h2>
            @if ($menipis->isNotEmpty())
            <div class="peringatan mb-3">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle"></i> Stok Menipis! ({{ $jmlMenipis }})</div>
                <ul class="mb-0 ps-3">@foreach ($menipis as $m)<li>{{ $m->nama_barang }}: {{ $m->stok <= 0 ? 'habis' : 'sisa '.$m->stok }}</li>@endforeach</ul>
            </div>
            @else
            <div class="peringatan aman mb-3"><i class="bi bi-check-circle"></i> Semua stok barang aman.</div>
            @endif
            <div class="d-grid gap-2 tanpa-cetak">
                @if (auth()->user()->can('admin'))<a href="{{ route('user.create') }}" class="btn btn-garis justify-content-start"><i class="bi bi-plus-lg"></i> Kasir Baru</a>@endif
                <a href="{{ route('barang.create') }}" class="btn btn-garis justify-content-start"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
                @if (auth()->user()->can('admin'))<a href="{{ route('pembelian.index') }}" class="btn btn-garis justify-content-start"><i class="bi bi-plus-lg"></i> Entri Pembelian</a>@endif
            </div>
        </div>
        <div class="kartu kartu-pad">
            <h2 class="judul-kartu mb-3">Grafik Penjualan Jam Sibuk</h2>
            @if (array_sum($jam) > 0)
            <div class="grafik-jam">
                @foreach ($jam as $j => $n)
                <div title="{{ $n }} transaksi pukul {{ sprintf('%02d', $j) }}.00"><span class="batang {{ $n ? '' : 'kosong' }}" style="height:{{ $n ? max(6, round($n / $maksJam * 100)) : 3 }}%"></span><small>{{ sprintf('%02d', $j) }}</small></div>
                @endforeach
            </div>
            <div class="stat-ket mt-2">Jumlah transaksi per jam pada periode ini.</div>
            @else
            <p class="text-muted mb-0">Belum ada data jam transaksi. Grafik terisi otomatis dari transaksi baru.</p>
            @endif
        </div>
    </div>
</div>
@endsection
