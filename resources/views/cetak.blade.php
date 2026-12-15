@php $p = \App\Models\Pengaturan::first(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $judul }}</title>
<style>
    body { font-family: system-ui, 'Segoe UI', Arial, sans-serif; font-size: 13px; color: #111; margin: 0; padding: 24px; }
    .kop { text-align: center; margin-bottom: 14px; }
    .kop h1 { font-size: 18px; margin: 0; } .kop div { color: #444; }
    h2 { font-size: 16px; margin: 14px 0 2px; } .periode { color: #555; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #bbb; padding: 6px 8px; text-align: left; } th { background: #f3f4f6; }
    td.kanan { text-align: right; } tfoot td { font-weight: 700; background: #fafafa; }
    .alat { margin-top: 16px; display: flex; gap: 8px; }
    .alat button, .alat a { padding: 8px 14px; border: 1px solid #1f8a4c; border-radius: 6px; background: #1f8a4c; color: #fff; font-size: 13px; text-decoration: none; cursor: pointer; }
    .alat a { background: #fff; color: #1f8a4c; }
    @media print { body { padding: 0; } .alat { display: none; } }
</style>
</head>
<body>
<div class="kop"><h1>{{ $p->nama_toko ?? 'Toko Kelontong' }}</h1>
    @if ($p && $p->alamat)<div>{{ $p->alamat }}</div>@endif @if ($p && $p->telepon)<div>Telp. {{ $p->telepon }}</div>@endif</div>
<hr>
<h2>{{ $judul }}</h2>
<div class="periode">@if ($periode)Periode: {{ \Carbon\Carbon::parse($awal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($akhir)->format('d/m/Y') }}@else Per tanggal: {{ now()->format('d/m/Y') }}@endif</div>
<table>
    <thead><tr>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse ($baris as $b)
    <tr>@foreach ($b as $i => $sel)<td class="{{ in_array($i, $uang, true) ? 'kanan' : '' }}">{{ in_array($i, $uang, true) ? 'Rp '.number_format($sel, 0, ',', '.') : $sel }}</td>@endforeach</tr>
    @empty
    <tr><td colspan="{{ count($kolom) }}" style="text-align:center;color:#777">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
    @if ($total)<tfoot><tr><td colspan="{{ count($kolom) - 1 }}" class="kanan">{{ $total[0] }}</td><td class="kanan">Rp {{ number_format($total[1], 0, ',', '.') }}</td></tr></tfoot>@endif
</table>
<div class="alat"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a href="javascript:window.close()">Tutup</a></div>
@if ($otomatis)<script>window.addEventListener('load', function () { window.print(); });</script>@endif
</body>
</html>
