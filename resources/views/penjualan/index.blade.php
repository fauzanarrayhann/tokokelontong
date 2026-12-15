@extends('layouts.app')
@section('bagian', 'Penjualan')
@section('halaman', 'Riwayat Transaksi')
@section('cari_aksi', route('penjualan.index'))
@section('cari_hint', 'Cari nomor transaksi, kasir, atau pelanggan...')
@section('isi')
<div class="kepala-halaman">
    <div><h1 class="judul-halaman">Transaksi Penjualan</h1><p class="sub-halaman">Kelola, pantau, dan catat semua transaksi penjualan kasir di toko.</p></div>
    <div class="aksi-halaman tanpa-cetak">
        <a href="{{ route('penjualan.create') }}" class="btn btn-hijau"><i class="bi bi-plus-lg"></i> Transaksi Baru (F2)</a>
        <a href="{{ route('penjualan.ekspor', request()->query()) }}" class="btn btn-garis"><i class="bi bi-download"></i> Ekspor Riwayat</a>
        <button type="button" class="btn btn-garis" onclick="document.getElementById('awal').focus()"><i class="bi bi-funnel"></i> Filter Tanggal</button>
    </div>
</div>

<form method="get" class="kartu kartu-pad mb-3 saring tanpa-cetak">
    <div class="cari-kecil"><i class="bi bi-search"></i><input name="q" value="{{ request('q') }}" class="isian" placeholder="Cari Kode Transaksi / Kasir..." aria-label="Cari"></div>
    <input type="date" id="awal" name="awal" value="{{ request('awal') }}" class="isian" aria-label="Tanggal awal">
    <input type="date" name="akhir" value="{{ request('akhir') }}" class="isian" aria-label="Tanggal akhir">
    <select name="metode" class="form-select pilih" aria-label="Metode pembayaran">
        <option value="">Semua Pembayaran (Tunai, QRIS)</option>
        @foreach (['Tunai', 'QRIS'] as $m)<option value="{{ $m }}" @selected(request('metode') === $m)>{{ $m }}</option>@endforeach
    </select>
    <a href="{{ route('penjualan.index') }}" class="btn btn-garis">Clear Filters</a>
    <button class="btn btn-hijau">Terapkan</button>
</form>

<div class="kartu kartu-pad">
    <h2 class="judul-kartu">Daftar Transaksi Penjualan</h2>
    <p class="sub-kartu">Menampilkan {{ $data->count() }} dari {{ $data->total() }} transaksi{{ request()->hasAny(['q', 'awal', 'akhir', 'metode']) ? ' sesuai filter' : ' terbaru' }}</p>
    <div class="kotak-tabel gulir"><table class="tabel">
        <thead><tr><th>No</th><th>Kode Transaksi</th><th>Tanggal &amp; Waktu</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Status</th><th class="kanan">Aksi</th></tr></thead>
        <tbody>
        @forelse ($data as $t)
        <tr><td>{{ $data->firstItem() + $loop->index }}</td><td>{{ $t->kode_transaksi }}</td>
            <td>{{ $t->tanggal->format('d/m/Y') }}{{ $t->waktu ? ' • '.substr($t->waktu, 0, 5) : '' }}</td>
            <td>{{ $t->user->nama_user ?? '-' }}</td><td>{{ $t->metode ?? 'Tunai' }}</td>
            <td><b>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</b></td><td><span class="lencana l-hijau">Sukses</span></td>
            <td><div class="aksi">
                <a class="btn btn-garis btn-sm" href="{{ route('penjualan.show', $t->id_transaksi) }}"><i class="bi bi-eye"></i> Detail</a>
                <a class="btn btn-garis btn-sm" href="{{ route('penjualan.struk', [$t->id_transaksi, 'cetak' => 1]) }}" target="_blank"><i class="bi bi-printer"></i> Cetak Struk</a>
            </div></td></tr>
        @empty
        <tr><td colspan="8" class="kosong">Tidak ada transaksi yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.paging', ['data' => $data, 'satuan' => 'Transaksi'])
    <div class="d-flex flex-wrap gap-2 mt-3">
        <span class="chip-ringkas">Total Transaksi: {{ $ringkas['total'] }}</span>
        <span class="chip-ringkas">Omset Hari Ini: Rp {{ number_format($ringkas['omset'], 0, ',', '.') }}</span>
        <span class="chip-ringkas">Pembayaran Tunai: Rp {{ number_format($ringkas['tunai'], 0, ',', '.') }}</span>
        <span class="chip-ringkas">Pembayaran QRIS: Rp {{ number_format($ringkas['qris'], 0, ',', '.') }}</span>
    </div>
</div>
@endsection
