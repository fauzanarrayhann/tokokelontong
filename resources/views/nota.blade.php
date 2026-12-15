@php
    $p = \App\Models\Pengaturan::first();
    $oleh = $t->user;
    $pembeli = $oleh && $oleh->level_user === 'pembeli';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk {{ $t->kode_transaksi }}</title>
<style>
    body { font-family: 'Courier New', monospace; font-size: 13px; color: #000; background: #f3f4f6; margin: 0; padding: 20px; }
    .struk { width: 300px; margin: 0 auto; padding: 18px 16px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.12); }
    .tengah { text-align: center; }
    h1 { font-size: 17px; margin: 0 0 4px; }
    hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 1px 0; vertical-align: top; }
    td.kanan { text-align: right; }
    .tebal { font-weight: bold; }
    .tombol { width: 300px; margin: 14px auto 0; display: flex; gap: 8px; font-family: system-ui, sans-serif; }
    .tombol button, .tombol a { flex: 1; padding: 9px; border: 1px solid #1f8a4c; border-radius: 8px; text-align: center; font-size: 14px; text-decoration: none; cursor: pointer; }
    .tombol button { background: #1f8a4c; color: #fff; }
    .tombol a { background: #fff; color: #1f8a4c; }
    @media print { body { background: #fff; padding: 0; } .struk { box-shadow: none; width: 100%; } .tombol { display: none; } }
</style>
</head>
<body>
<div class="struk">
    <div class="tengah">
        <h1>{{ strtoupper($p->nama_toko ?? 'TOKO KELONTONG') }}</h1>
        @if ($p && $p->alamat)<div>{{ $p->alamat }}</div>@endif
        @if ($p && $p->telepon)<div>Telp. {{ $p->telepon }}</div>@endif
    </div>
    <hr>
    <table>
        <tr><td>Kode</td><td class="kanan">{{ $t->kode_transaksi }}</td></tr>
        <tr><td>Tanggal</td><td class="kanan">{{ $t->tanggal->format('d/m/Y') }}{{ $t->waktu ? ' '.substr($t->waktu, 0, 5) : '' }}</td></tr>
        <tr><td>{{ $pembeli ? 'Pesanan' : 'Kasir' }}</td><td class="kanan">{{ $oleh->nama_user ?? '-' }}</td></tr>
        <tr><td>Pelanggan</td><td class="kanan">{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td></tr>
        <tr><td>Bayar</td><td class="kanan">{{ $t->metode ?? 'Tunai' }}</td></tr>
    </table>
    <hr>
    <div>{{ $t->nama_barang }}</div>
    <table><tr><td>{{ $t->jumlah_barang }} x {{ number_format($t->harga_satuan, 0, ',', '.') }}</td><td class="kanan">{{ number_format($t->total_bayar, 0, ',', '.') }}</td></tr></table>
    <hr>
    <table>
        <tr><td>Subtotal</td><td class="kanan">{{ number_format($t->total_bayar, 0, ',', '.') }}</td></tr>
        @if ($p && $p->tampil_pajak)<tr><td>Pajak / Layanan (0%)</td><td class="kanan">0</td></tr>@endif
        <tr class="tebal"><td>TOTAL</td><td class="kanan">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td></tr>
    </table>
    <hr>
    <div class="tengah">{{ $p->footer_struk ?? 'Terima Kasih' }}</div>
</div>
<div class="tombol">
    <button type="button" onclick="window.print()">Cetak</button>
    <a href="{{ $kembali ?? route('penjualan.index') }}">Kembali</a>
</div>
@if (!empty($cetak))<script>window.addEventListener('load', function () { window.print(); });</script>@endif
</body>
</html>
