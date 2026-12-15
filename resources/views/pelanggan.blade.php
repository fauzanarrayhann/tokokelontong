@extends('layouts.app')
@section('bagian', 'Penjualan')
@section('halaman', 'Pelanggan')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Pelanggan</h1><p class="sub-halaman">Data pelanggan toko, termasuk pembeli yang mendaftar sendiri.</p></div>
    <a href="{{ route('penjualan.create') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Transaksi Baru</a></div>
<div class="row g-3">
    <div class="col-lg-4">
        <form method="post" action="{{ route('pelanggan.store') }}" class="kartu kartu-pad">
            @csrf
            <h2 class="judul-kartu mb-3">Tambah Pelanggan</h2>
            <div class="mb-3"><label class="lbl" for="nama_pelanggan">Nama</label><input id="nama_pelanggan" name="nama_pelanggan" class="isian" required></div>
            <div class="mb-3"><label class="lbl" for="no_hp">No HP</label><input id="no_hp" name="no_hp" class="isian" required></div>
            <div class="mb-3"><label class="lbl" for="alamat">Alamat</label><input id="alamat" name="alamat" class="isian" required></div>
            <button class="btn btn-hijau w-100">Simpan</button>
        </form>
    </div>
    <div class="col-lg-8"><div class="kartu kartu-pad">
        <div class="kotak-tabel gulir"><table class="tabel">
            <thead><tr><th>Nama</th><th>No HP</th><th>Alamat</th></tr></thead>
            <tbody>@forelse ($data as $p)<tr><td>{{ $p->nama_pelanggan }}</td><td>{{ $p->no_hp }}</td><td>{{ $p->alamat }}</td></tr>@empty<tr><td colspan="3" class="kosong">Belum ada pelanggan.</td></tr>@endforelse</tbody>
        </table></div>
        @include('partials.paging', ['data' => $data, 'satuan' => 'Pelanggan'])
    </div></div>
</div>
@endsection
