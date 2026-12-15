@extends('layouts.app')
@section('bagian', 'Belanja')
@section('halaman', 'Riwayat Belanja')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Riwayat Belanja</h1><p class="sub-halaman">Semua pembelian Anda di toko ini.</p></div>
    <a href="{{ route('toko.index') }}" class="btn btn-hijau"><i class="bi bi-shop"></i> Belanja Lagi</a></div>
<div class="kartu kartu-pad">
    <div class="kotak-tabel gulir"><table class="tabel">
        <thead><tr><th>No</th><th>Kode Transaksi</th><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Total</th><th class="kanan">Nota</th></tr></thead>
        <tbody>
        @forelse ($data as $t)
        <tr><td>{{ $data->firstItem() + $loop->index }}</td><td>{{ $t->kode_transaksi }}</td>
            <td>{{ $t->tanggal->format('d/m/Y') }}{{ $t->waktu ? ' • '.substr($t->waktu, 0, 5) : '' }}</td>
            <td>{{ $t->nama_barang }}</td><td>{{ $t->jumlah_barang }}</td><td><b>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</b></td>
            <td><div class="aksi"><a class="btn btn-garis btn-sm" href="{{ route('toko.nota', $t->id_transaksi) }}"><i class="bi bi-receipt"></i> Lihat Nota</a></div></td></tr>
        @empty
        <tr><td colspan="7" class="kosong">Anda belum pernah berbelanja.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.paging', ['data' => $data, 'satuan' => 'Transaksi'])
</div>
@endsection
