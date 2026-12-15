@extends('layouts.app')
@section('bagian', 'Penjualan')
@section('halaman', 'Transaksi Baru')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Transaksi Baru</h1><p class="sub-halaman">Catat penjualan kasir. Stok barang berkurang otomatis.</p></div>
    <a href="{{ route('penjualan.index') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="post" action="{{ route('penjualan.store') }}" class="kartu kartu-pad form-sempit">
    @csrf
    <div class="mb-3"><label class="lbl" for="id_pelanggan">Pelanggan</label>
        <select name="id_pelanggan" id="id_pelanggan" class="form-select isian">@foreach ($pelanggan as $p)<option value="{{ $p->id_pelanggan }}" @selected(old('id_pelanggan') == $p->id_pelanggan)>{{ $p->nama_pelanggan }}</option>@endforeach</select><a href="{{ route('pelanggan.index') }}" class="small">+ Tambah / kelola pelanggan</a></div>
    <div class="mb-3"><label class="lbl" for="barang">Barang</label>
        <select name="id_barang" id="barang" class="form-select isian">@foreach ($barang as $b)<option value="{{ $b->id_barang }}" data-harga="{{ (float) $b->harga_jual }}" data-stok="{{ $b->stok }}" @selected(old('id_barang') == $b->id_barang)>{{ $b->nama_barang }} - Rp {{ number_format($b->harga_jual, 0, ',', '.') }} (stok {{ $b->stok }})</option>@endforeach</select></div>
    <div class="mb-3"><label class="lbl" for="jumlah">Jumlah</label>
        <input type="number" name="jumlah_barang" id="jumlah" min="1" value="{{ old('jumlah_barang', 1) }}" class="isian"></div>
    <div class="mb-3"><span class="lbl">Metode Pembayaran</span>
        <div class="segmen">
            <label><input type="radio" name="metode" value="Tunai" @checked(old('metode', 'Tunai') === 'Tunai')><span><i class="bi bi-cash-coin"></i> Tunai</span></label>
            @if ($qris)<label><input type="radio" name="metode" value="QRIS" @checked(old('metode') === 'QRIS')><span><i class="bi bi-qr-code"></i> QRIS</span></label>@endif
        </div></div>
    <div class="kotak-total mb-3"><span>Total Pembayaran</span><strong id="total">Rp 0</strong></div>
    <button class="btn btn-hijau w-100" style="height:42px"><i class="bi bi-check2-circle"></i> Simpan Transaksi</button>
</form>
@endsection
@push('skrip')
<script>
(function () {
    var pilih = document.getElementById('barang'), jumlah = document.getElementById('jumlah'), total = document.getElementById('total');
    function hitung() {
        var o = pilih.options[pilih.selectedIndex];
        var n = parseInt(jumlah.value, 10) || 0;
        total.textContent = o ? 'Rp ' + (n * parseFloat(o.dataset.harga)).toLocaleString('id-ID') : 'Rp 0';
        if (o) jumlah.max = o.dataset.stok;
    }
    pilih.addEventListener('change', hitung); jumlah.addEventListener('input', hitung); hitung();
})();
</script>
@endpush
