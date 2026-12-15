@extends('layouts.app')
@section('bagian', 'Laporan')
@section('halaman', 'Laporan Keuangan & Toko')
@section('cari_aksi', route('penjualan.index'))
@section('cari_hint', 'Cari transaksi penjualan...')
@section('isi')
@php
    $tgl = fn ($d) => \Carbon\Carbon::parse($d)->format('d/m/Y');
    $untung = $penjualan - $pembelian;
    $kartu = [
        ['penjualan', 'Laporan Penjualan', 'cart3', 'ik-hijau', 'graph-up-arrow', 'Total Omzet: Rp '.number_format($penjualan, 0, ',', '.').' ('.$trxJual.' Trx)'],
        ['pembelian', 'Laporan Pembelian & Restok', 'box-seam', 'ik-biru', 'download', 'Total Belanja: Rp '.number_format($pembelian, 0, ',', '.').' ('.$trxBeli.' Trx)'],
        ['stok', 'Laporan Stok & Inventaris', 'clipboard-check', 'ik-kuning', 'card-checklist', $jmlProduk.' Produk | Total Aset: Rp '.number_format($asetStok, 0, ',', '.')],
        ['user', 'Laporan Aktivitas User (Kasir)', 'people', 'ik-ungu', 'person-lines-fill', $jmlUser.' User | '.$kasirHariIni.' Kasir Aktif Hari Ini'],
    ];
    $q = ['awal' => $awal, 'akhir' => $akhir];
@endphp
<div class="kepala-halaman"><div><h1 class="judul-halaman">Laporan &amp; Analitik Toko</h1><p class="sub-halaman">Analisis performa keuangan, penjualan, pembelian, stok barang, dan aktivitas pengguna.</p></div></div>

<form method="get" class="kartu kartu-pad mb-3 saring tanpa-cetak">
    <b>Periode Laporan:</b>
    <label class="d-flex align-items-center gap-2 mb-0">Tanggal Awal <input type="date" name="awal" value="{{ $awal }}" class="isian"></label>
    <label class="d-flex align-items-center gap-2 mb-0">Tanggal Akhir <input type="date" name="akhir" value="{{ $akhir }}" class="isian"></label>
    <button class="btn btn-hijau ms-auto"><i class="bi bi-check2-circle"></i> Terapkan Periode</button>
</form>

<div class="row g-3 mb-3">
    @foreach ($kartu as [$jenis, $judul, $ikon, $warna, $ikon2, $ringkas])
    <div class="col-sm-6 col-xl-3"><div class="kartu stat">
        <div class="d-flex justify-content-between"><div class="stat-ikon {{ $warna }}"><i class="bi bi-{{ $ikon }}"></i></div><i class="bi bi-{{ $ikon2 }} fs-4 text-muted"></i></div>
        <h2 class="judul-kartu">{{ $judul }}</h2>
        <div class="stat-ket mb-3">{{ $ringkas }}</div>
        <div class="d-flex flex-wrap gap-2 tanpa-cetak">
            <a class="btn btn-garis btn-sm" target="_blank" href="{{ route('laporan.cetak', [$jenis] + $q) }}"><i class="bi bi-eye"></i> Pratinjau Laporan</a>
            <a class="btn btn-garis btn-sm" target="_blank" href="{{ route('laporan.cetak', [$jenis] + $q + ['cetak' => 1]) }}"><i class="bi bi-file-earmark-pdf"></i> Ekspor PDF</a>
            <a class="btn btn-garis btn-sm" href="{{ route('laporan.cetak', [$jenis] + $q + ['format' => 'csv']) }}"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel</a>
        </div>
    </div></div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-xl-8"><div class="kartu kartu-pad">
        <h2 class="judul-kartu mb-3">Pratinjau Ringkasan Laporan Penjualan ({{ $tgl($awal) }} - {{ $tgl($akhir) }})</h2>
        <div class="kotak-tabel gulir"><table class="tabel">
            <thead><tr><th>No</th><th>Tanggal</th><th>Total Transaksi</th><th>Metode Tunai</th><th>Metode QRIS</th><th class="kanan">Total Pendapatan</th></tr></thead>
            <tbody>
            @forelse ($harian as $h)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $tgl($h->tanggal) }}</td><td>{{ $h->trx }} Transaksi</td>
                <td>Rp {{ number_format($h->tunai, 0, ',', '.') }}</td><td>Rp {{ number_format($h->qris, 0, ',', '.') }}</td><td class="kanan"><b>Rp {{ number_format($h->total, 0, ',', '.') }}</b></td></tr>
            @empty
            <tr><td colspan="6" class="kosong">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="stat-ket mt-2">Menampilkan maksimal 10 hari terbaru. Gunakan Ekspor untuk data lengkap.</div>
    </div></div>
    <div class="col-xl-4"><div class="kartu kartu-pad">
        <h2 class="judul-kartu mb-3">Metrik Finansial Cepat</h2>
        <div class="d-flex align-items-center gap-3 p-3 mb-3 rounded-3" style="background:#f9fafb;border:1px solid #eef0f3">
            <div class="pie" style="background:{{ $penjualan > 0 ? 'conic-gradient(#3b82f6 0 '.$persenQris.'%, #22a06b 0)' : '#e5e7eb' }}" role="img" aria-label="Tunai {{ $persenTunai }} persen, QRIS {{ $persenQris }} persen"></div>
            <div class="flex-grow-1 small">
                <div class="fw-semibold mb-1">Metode Pembayaran</div>
                <div class="d-flex justify-content-between"><span><span class="titik" style="background:#22a06b"></span>Tunai</span><span>{{ $persenTunai }}%</span></div>
                <div class="d-flex justify-content-between"><span><span class="titik" style="background:#3b82f6"></span>QRIS</span><span>{{ $persenQris }}%</span></div>
            </div>
        </div>
        <div class="d-flex justify-content-between py-2"><span>Total Penjualan</span><span>Rp {{ number_format($penjualan, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between py-2"><span>Total Pembelian</span><span>Rp {{ number_format($pembelian, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between py-2 border-top fw-bold"><span>Estimasi Keuntungan Kotor</span><span class="{{ $untung >= 0 ? '' : 'turun' }}">{{ $untung < 0 ? '-' : '' }}Rp {{ number_format(abs($untung), 0, ',', '.') }}</span></div>
        <div class="stat-ket">Penjualan dikurangi pembelian pada periode yang sama.</div>
    </div></div>
</div>
@endsection
