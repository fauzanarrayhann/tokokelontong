@extends('layouts.app')
@section('bagian', 'Belanja')
@section('halaman', 'Daftar Barang')
@section('cari_aksi', route('toko.index'))
@section('cari_hint', 'Cari nama barang...')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Belanja</h1><p class="sub-halaman">Halo, {{ auth()->user()->nama_user }}. Pilih barang yang ingin Anda beli.</p></div></div>

@if ($barang->isEmpty())
    <div class="kartu kartu-pad text-center text-muted"><i class="bi bi-box-seam fs-1"></i>
        <div>{{ request('q') ? 'Tidak ada barang yang cocok dengan pencarian Anda.' : 'Belum ada barang yang tersedia. Silakan kembali lagi nanti.' }}</div></div>
@else
<div class="row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-3">
    @foreach ($barang as $b)
    <div class="col"><div class="kartu produk">
        <div class="produk-gambar">@if ($b->gambar)<img src="{{ asset('img/barang/'.$b->gambar) }}" alt="{{ $b->nama_barang }}" loading="lazy">@else<i class="bi bi-box-seam fs-1"></i>@endif</div>
        <h6 class="mb-0 fw-semibold">{{ $b->nama_barang }}</h6>
        <small class="text-muted">{{ $b->kode_barang }}@if ($b->kategori) &middot; {{ $b->kategori }}@endif</small>
        <div class="fs-5 fw-bold text-success mt-2">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</div>
        <small class="mb-3 {{ $b->stok <= 5 ? 'text-danger' : 'text-muted' }}">{{ $b->stok <= 5 ? 'Sisa '.$b->stok : 'Stok '.$b->stok }}</small>
        <form method="post" action="{{ route('toko.beli') }}" class="mt-auto d-flex gap-2" data-nama="{{ $b->nama_barang }}" data-harga="{{ (float) $b->harga_jual }}">
            @csrf
            <input type="hidden" name="id_barang" value="{{ $b->id_barang }}">
            <input type="number" name="jumlah_barang" value="1" min="1" max="{{ $b->stok }}" class="isian" style="width:76px;height:34px" aria-label="Jumlah {{ $b->nama_barang }}">
            <button class="btn btn-hijau btn-sm flex-grow-1"><i class="bi bi-bag-plus"></i> Beli</button>
        </form>
    </div></div>
    @endforeach
</div>
@include('partials.paging', ['data' => $barang, 'satuan' => 'Barang'])
@endif
@endsection
@push('skrip')
<script>
document.querySelectorAll('form[data-nama]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
        var jml = parseInt(f.elements.jumlah_barang.value, 10) || 0;
        var total = jml * parseFloat(f.dataset.harga);
        if (!confirm('Beli ' + jml + ' x ' + f.dataset.nama + '?\nTotal Rp ' + total.toLocaleString('id-ID'))) e.preventDefault();
    });
});
</script>
@endpush
