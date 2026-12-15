@extends('layouts.app')
@section('bagian', 'Pembelian')
@section('halaman', 'Restok Barang')
@section('cari_aksi', route('pembelian.index'))
@section('cari_hint', 'Cari transaksi pembelian, supplier, barang...')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">Pembelian Stok (Restok)</h1><p class="sub-halaman">Catat penerimaan stok barang dari supplier dan kelola riwayat pembelian.</p></div></div>
<div class="row g-3">
    <div class="col-lg-4">
        <form method="post" action="{{ route('pembelian.store') }}" class="kartu kartu-pad">
            @csrf
            <h2 class="judul-kartu">Form Tambah Pembelian Baru</h2>
            <p class="sub-kartu">Input data pembelian barang dari supplier</p>
            <div class="mb-3"><label class="lbl" for="tanggal">Tanggal Pembelian</label><input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="isian"></div>
            <div class="mb-3"><label class="lbl" for="supplier">Supplier</label><input id="supplier" name="supplier" list="daftarSupplier" value="{{ old('supplier') }}" class="isian" placeholder="Nama supplier" autocomplete="off">
                <datalist id="daftarSupplier">@foreach ($supplier as $s)<option value="{{ $s }}">@endforeach</datalist></div>
            <div class="mb-3"><label class="lbl" for="barang">Pilih Barang</label>
                <select id="barang" name="id_barang" class="form-select isian">@foreach ($barang as $b)<option value="{{ $b->id_barang }}" data-harga="{{ (float) $b->harga_beli }}" @selected(old('id_barang') == $b->id_barang)>{{ $b->nama_barang }} ({{ $b->kode_barang }})</option>@endforeach</select></div>
            <div class="row g-2 mb-3">
                <div class="col-5"><label class="lbl" for="jumlah">Jumlah (Pcs/Box)</label><input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" class="isian"></div>
                <div class="col-7"><label class="lbl" for="harga">Harga Beli Satuan (Rp)</label><input type="number" id="harga" name="harga_beli" min="0" value="{{ old('harga_beli') }}" class="isian"></div>
            </div>
            <div class="kotak-total mb-3"><span>Total Pembelian:</span><strong id="total">Rp 0</strong></div>
            <button class="btn btn-hijau w-100" style="height:42px"><i class="bi bi-plus-lg"></i> Simpan Pembelian</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="kartu kartu-pad">
            <h2 class="judul-kartu mb-3">Riwayat Pembelian Barang</h2>
            <form method="get" class="saring mb-3 tanpa-cetak">
                <div class="cari-kecil"><i class="bi bi-search"></i><input name="q" value="{{ request('q') }}" class="isian" placeholder="Cari supplier / barang..." aria-label="Cari"></div>
                <select name="rentang" class="form-select pilih" onchange="this.form.submit()" aria-label="Rentang waktu">
                    @foreach (['' => 'Semua Waktu', 'bulan' => 'Bulan Ini', '30hari' => '30 Hari Terakhir'] as $k => $label)<option value="{{ $k }}" @selected(request('rentang', '') === $k)>{{ $label }}</option>@endforeach
                </select>
                <a href="{{ route('pembelian.ekspor', request()->query()) }}" class="btn btn-garis"><i class="bi bi-download"></i> Ekspor Excel</a>
                <button type="button" class="btn btn-garis" onclick="window.print()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            </form>
            <div class="kotak-tabel gulir"><table class="tabel">
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Supplier</th><th>Nama Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Total</th><th class="kanan">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $p)
                <tr><td>PB{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $p->tanggal->format('d/m/Y') }}</td><td>{{ $p->supplier }}</td><td>{{ $p->nama_barang }}</td>
                    <td>{{ $p->jumlah }} Pcs</td><td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td><td><b>Rp {{ number_format($p->total, 0, ',', '.') }}</b></td>
                    <td><div class="aksi">
                        <a class="btn btn-garis btn-sm" href="{{ route('pembelian.edit', $p->id) }}"><i class="bi bi-pencil"></i> Edit</a>
                        <form method="post" action="{{ route('pembelian.destroy', $p->id) }}" onsubmit="return confirm('Hapus pembelian ini? Stok barang akan dikurangi.')">@csrf @method('DELETE')<button class="btn btn-garis btn-sm bahaya"><i class="bi bi-trash"></i> Hapus</button></form>
                    </div></td></tr>
                @empty
                <tr><td colspan="8" class="kosong">Belum ada riwayat pembelian.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            @include('partials.paging', ['data' => $data, 'satuan' => 'Riwayat'])
        </div>
    </div>
</div>
@endsection
@push('skrip')
<script>
(function () {
    var pilih = document.getElementById('barang'), jumlah = document.getElementById('jumlah'), harga = document.getElementById('harga'), total = document.getElementById('total');
    function hitung() { total.textContent = 'Rp ' + ((parseInt(jumlah.value, 10) || 0) * (parseFloat(harga.value) || 0)).toLocaleString('id-ID'); }
    pilih.addEventListener('change', function () { harga.value = pilih.options[pilih.selectedIndex].dataset.harga; hitung(); });
    jumlah.addEventListener('input', hitung); harga.addEventListener('input', hitung);
    if (harga.value === '') harga.value = pilih.options[pilih.selectedIndex].dataset.harga;
    hitung();
})();
</script>
@endpush
