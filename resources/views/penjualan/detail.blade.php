@extends('layouts.app')
@section('bagian', 'Penjualan')
@section('halaman', 'Detail '.$t->kode_transaksi)
@section('isi')
<div class="kepala-halaman">
    <div><h1 class="judul-halaman">Detail Transaksi {{ $t->kode_transaksi }}</h1><p class="sub-halaman">Rincian transaksi penjualan.</p></div>
    <div class="aksi-halaman tanpa-cetak">
        <a href="{{ route('penjualan.index') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="{{ route('penjualan.struk', [$t->id_transaksi, 'cetak' => 1]) }}" target="_blank" class="btn btn-hijau"><i class="bi bi-printer"></i> Cetak Struk</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-5"><div class="kartu kartu-pad">
        <h2 class="judul-kartu mb-3">Informasi Transaksi</h2>
        <table class="tabel"><tbody>
            <tr><td class="text-muted">Kode</td><td><b>{{ $t->kode_transaksi }}</b></td></tr>
            <tr><td class="text-muted">Tanggal &amp; Waktu</td><td>{{ $t->tanggal->format('d/m/Y') }}{{ $t->waktu ? ' • '.substr($t->waktu, 0, 5) : '' }}</td></tr>
            <tr><td class="text-muted">Kasir</td><td>{{ $t->user->nama_user ?? '-' }}</td></tr>
            <tr><td class="text-muted">Pelanggan</td><td>{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td></tr>
            <tr><td class="text-muted">Metode</td><td>{{ $t->metode ?? 'Tunai' }}</td></tr>
            <tr><td class="text-muted">Status</td><td><span class="lencana l-hijau">Sukses</span></td></tr>
        </tbody></table>
    </div></div>
    <div class="col-lg-7"><div class="kartu kartu-pad">
        <h2 class="judul-kartu mb-3">Rincian Barang</h2>
        <div class="kotak-tabel gulir"><table class="tabel">
            <thead><tr><th>Barang</th><th class="kanan">Harga Satuan</th><th class="kanan">Jumlah</th><th class="kanan">Subtotal</th></tr></thead>
            <tbody><tr><td>{{ $t->nama_barang }}</td><td class="kanan">Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td><td class="kanan">{{ $t->jumlah_barang }}</td>
                <td class="kanan">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td></tr></tbody>
        </table></div>
        <div class="kotak-total mt-3"><span>Total Bayar</span><strong>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</strong></div>
    </div></div>
</div>
@endsection
