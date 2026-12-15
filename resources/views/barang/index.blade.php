@extends('layouts.app')
@section('bagian', 'Data Barang')
@section('halaman', 'Daftar Produk')
@section('cari_aksi', route('barang.index'))
@section('cari_hint', 'Cari nama barang, kode, atau kategori...')
@section('isi')
<div class="kepala-halaman">
    <div><h1 class="judul-halaman">Data Barang &amp; Inventaris</h1><p class="sub-halaman">Kelola katalog produk, stok, harga beli, harga jual, dan kategori barang.</p></div>
    <div class="aksi-halaman tanpa-cetak">
        <a href="{{ route('barang.create') }}" class="btn btn-hijau"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
        <button type="button" class="btn btn-garis" data-bs-toggle="modal" data-bs-target="#modalImpor"><i class="bi bi-file-earmark-arrow-up"></i> Import CSV</button>
        <a href="{{ route('barang.ekspor') }}" class="btn btn-garis"><i class="bi bi-download"></i> Unduh Katalog</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Total Produk</div><div class="stat-nilai">{{ $stat['total'] }} Item</div><div class="stat-ket">{{ $stat['kategori'] }} Kategori</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Stok Aman</div><div class="stat-nilai">{{ $stat['aman'] }} Produk</div><div class="stat-ket">Hijau</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Stok Menipis</div><div class="stat-nilai">{{ $stat['menipis'] }} Produk</div><div class="stat-ket">Kuning (Sisa &lt; {{ $batas }})</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Total Nilai Stok</div><div class="stat-nilai">Rp {{ number_format($stat['nilai'], 0, ',', '.') }}</div><div class="stat-ket">Asset Value (harga beli)</div></div></div>
</div>

<div class="kartu kartu-pad">
    <form method="get" class="saring mb-3 tanpa-cetak">
        <div class="cari-kecil"><i class="bi bi-search"></i><input name="q" value="{{ request('q') }}" class="isian" placeholder="Cari nama barang..." aria-label="Cari barang"></div>
        <select name="kategori" class="form-select pilih" onchange="this.form.submit()" aria-label="Kategori">
            <option value="">Semua Kategori</option>
            @foreach ($daftarKategori as $k)<option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach
        </select>
        <select name="status" class="form-select pilih" onchange="this.form.submit()" aria-label="Status stok">
            <option value="">Status Stok (Semua)</option>
            @foreach (['aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $k => $label)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>@endforeach
        </select>
        <select name="urut" class="form-select pilih" onchange="this.form.submit()" aria-label="Urutkan">
            @foreach (['kode' => 'Urutkan: Kode', 'terbaru' => 'Terbaru', 'nama' => 'Nama (A-Z)', 'stok' => 'Stok Terendah', 'harga' => 'Harga Jual Tertinggi'] as $k => $label)<option value="{{ $k }}" @selected(request('urut', 'kode') === $k)>{{ $label }}</option>@endforeach
        </select>
    </form>
    <div class="kotak-tabel gulir"><table class="tabel">
        <thead><tr><th>No</th><th>Gambar</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Status Stok</th><th class="kanan">Aksi</th></tr></thead>
        <tbody>
        @forelse ($data as $b)
        <tr><td>{{ $data->firstItem() + $loop->index }}</td>
            <td>@if ($b->gambar)<img src="{{ asset('img/barang/'.$b->gambar) }}" alt="{{ $b->nama_barang }}" width="40" height="40" loading="lazy" class="gambar-mini">@else<span class="gambar-mini"><i class="bi bi-image"></i></span>@endif</td>
            <td>{{ $b->kode_barang }}</td><td>{{ $b->nama_barang }}</td><td>{{ $b->kategori ?? '-' }}</td>
            <td>Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td><td>Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td><td>{{ $b->stok }} Pcs</td>
            <td>@if ($b->stok <= 0)<span class="lencana l-merah">Habis</span>@elseif ($b->stok < $batas)<span class="lencana l-kuning">Menipis</span>@else<span class="lencana l-hijau">Aman</span>@endif</td>
            <td><div class="aksi">
                <a class="btn btn-garis btn-sm" href="{{ route('barang.edit', $b->id_barang) }}"><i class="bi bi-pencil"></i> Edit</a>
                <form method="post" action="{{ route('barang.destroy', $b->id_barang) }}" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="btn btn-garis btn-sm bahaya"><i class="bi bi-trash"></i> Hapus</button></form>
            </div></td></tr>
        @empty
        <tr><td colspan="10" class="kosong">Tidak ada barang yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.paging', ['data' => $data, 'satuan' => 'Produk'])
</div>

<div class="modal fade" id="modalImpor" tabindex="-1" aria-labelledby="judulImpor" aria-hidden="true">
    <div class="modal-dialog"><form class="modal-content" method="post" action="{{ route('barang.impor') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header"><h5 class="modal-title" id="judulImpor">Import Data Barang (CSV)</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body">
            <p class="small text-muted">Kolom yang dibaca: <code>kode_barang, nama_barang, kategori, harga_beli, harga_jual, stok</code>. Barang dengan kode yang sudah ada akan diperbarui, kode baru akan ditambahkan. Simpan dari Excel lewat <i>Save As &rarr; CSV</i>.</p>
            <input type="file" name="berkas" accept=".csv,.txt" class="form-control mb-2" required>
            <a href="{{ route('barang.ekspor') }}" class="small">Unduh katalog saat ini sebagai contoh format</a>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button><button class="btn btn-hijau"><i class="bi bi-upload"></i> Import</button></div>
    </form></div>
</div>
@endsection
