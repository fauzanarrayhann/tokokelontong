@extends('layouts.app')
@section('bagian', 'Pembelian')
@section('halaman', 'Ubah PB'.str_pad($p->id, 3, '0', STR_PAD_LEFT))
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Ubah Pembelian PB{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</h1><p class="sub-halaman">Barang: {{ $p->nama_barang }}. Mengubah jumlah ikut menyesuaikan stok.</p></div>
    <a href="{{ route('pembelian.index') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="post" action="{{ route('pembelian.update', $p->id) }}" class="kartu kartu-pad form-sempit">
    @csrf @method('PUT')
    <div class="mb-3"><label class="lbl" for="tanggal">Tanggal Pembelian</label><input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $p->tanggal->format('Y-m-d')) }}" class="isian"></div>
    <div class="mb-3"><label class="lbl" for="supplier">Supplier</label><input id="supplier" name="supplier" value="{{ old('supplier', $p->supplier) }}" class="isian"></div>
    <div class="row g-2 mb-3">
        <div class="col-5"><label class="lbl" for="jumlah">Jumlah</label><input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', $p->jumlah) }}" class="isian"></div>
        <div class="col-7"><label class="lbl" for="harga">Harga Beli Satuan (Rp)</label><input type="number" id="harga" name="harga_beli" min="0" value="{{ old('harga_beli', (float) $p->harga_beli) }}" class="isian"></div>
    </div>
    <div class="kotak-total mb-3"><span>Total Pembelian:</span><strong id="total">Rp 0</strong></div>
    <button class="btn btn-hijau w-100" style="height:42px"><i class="bi bi-check2"></i> Simpan Perubahan</button>
</form>
@endsection
@push('skrip')
<script>
(function () {
    var jumlah = document.getElementById('jumlah'), harga = document.getElementById('harga'), total = document.getElementById('total');
    function hitung() { total.textContent = 'Rp ' + ((parseInt(jumlah.value, 10) || 0) * (parseFloat(harga.value) || 0)).toLocaleString('id-ID'); }
    jumlah.addEventListener('input', hitung); harga.addEventListener('input', hitung); hitung();
})();
</script>
@endpush
