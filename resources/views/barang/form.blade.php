@extends('layouts.app')
@section('bagian', 'Data Barang')
@section('halaman', $b->exists ? 'Ubah Barang' : 'Tambah Barang')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">{{ $b->exists ? 'Ubah' : 'Tambah' }} Barang</h1><p class="sub-halaman">Isi data barang dan gambar produk.</p></div>
    <a href="{{ route('barang.index') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="post" enctype="multipart/form-data" class="kartu kartu-pad form-lebar" action="{{ $b->exists ? route('barang.update', $b->id_barang) : route('barang.store') }}">
    @csrf @if ($b->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4"><label class="lbl" for="kode_barang">Kode Barang</label><input id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $b->kode_barang) }}" class="isian"></div>
        <div class="col-md-8"><label class="lbl" for="nama_barang">Nama Barang</label><input id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $b->nama_barang) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="kategori">Kategori</label><input id="kategori" name="kategori" list="daftarKategori" value="{{ old('kategori', $b->kategori) }}" class="isian" placeholder="Mis. Sembako" autocomplete="off">
            <datalist id="daftarKategori">@foreach ($kategori as $k)<option value="{{ $k }}">@endforeach</datalist></div>
        <div class="col-md-6"><label class="lbl" for="stok">Stok</label><input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $b->stok) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="harga_beli">Harga Beli (Rp)</label><input id="harga_beli" name="harga_beli" type="number" min="0" value="{{ old('harga_beli', $b->harga_beli) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="harga_jual">Harga Jual (Rp)</label><input id="harga_jual" name="harga_jual" type="number" min="0" value="{{ old('harga_jual', $b->harga_jual) }}" class="isian"></div>
        <div class="col-12">
            <label class="lbl" for="gambar">Gambar</label>
            @if ($b->gambar)<div class="mb-2"><img src="{{ asset('img/barang/'.$b->gambar) }}" alt="{{ $b->nama_barang }}" class="rounded border" style="max-height:140px"></div>@endif
            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control">
            <small class="text-muted d-block mt-1">JPG, PNG, atau WEBP, maksimal 5 MB. Gambar diperkecil otomatis.</small>
            @if ($b->gambar)<div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar"><label class="form-check-label" for="hapus_gambar">Hapus gambar</label></div>@endif
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-hijau"><i class="bi bi-check2"></i> Simpan</button></div>
</form>
@endsection
