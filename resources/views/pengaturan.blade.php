@extends('layouts.app')
@section('bagian', 'Pengaturan')
@section('halaman', 'Konfigurasi Sistem')
@section('isi')
@php $terakhir = $riwayat[0] ?? null; @endphp
<div class="kepala-halaman"><div><h1 class="judul-halaman">Pengaturan Sistem &amp; Toko</h1><p class="sub-halaman">Kelola profil toko, ganti password, backup database, dan konfigurasi kasir.</p></div></div>
<div class="row g-3">
    <div class="col-lg-6">
        <form method="post" action="{{ route('pengaturan.profil') }}" class="kartu kartu-pad mb-3">
            @csrf
            <h2 class="judul-kartu mb-3">Profil Toko Kelontong</h2>
            <div class="mb-3"><label class="lbl" for="nama_toko">Nama Toko</label><div class="ikon-isian"><i class="bi bi-shop"></i><input id="nama_toko" name="nama_toko" value="{{ old('nama_toko', $p->nama_toko) }}" class="isian"></div></div>
            <div class="mb-3"><label class="lbl" for="alamat">Alamat Toko</label><div class="ikon-isian"><i class="bi bi-geo-alt"></i><input id="alamat" name="alamat" value="{{ old('alamat', $p->alamat) }}" class="isian"></div></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="lbl" for="telepon">Nomor Telepon</label><div class="ikon-isian"><i class="bi bi-telephone"></i><input id="telepon" name="telepon" value="{{ old('telepon', $p->telepon) }}" class="isian"></div></div>
                <div class="col-md-6"><label class="lbl" for="pemilik">Nama Pemilik / Administrator</label><input id="pemilik" name="pemilik" value="{{ old('pemilik', $p->pemilik) }}" class="isian"></div>
            </div>
            <button class="btn btn-hijau">Simpan Perubahan Profil</button>
        </form>

        <form method="post" action="{{ route('pengaturan.password') }}" class="kartu kartu-pad">
            @csrf
            <h2 class="judul-kartu mb-3">Ubah Password Keamanan</h2>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="lbl" for="lama">Password Lama</label><input type="password" id="lama" name="lama" class="isian" autocomplete="current-password" required></div>
                <div class="col-md-6"><label class="lbl" for="baru">Password Baru</label><input type="password" id="baru" name="baru" class="isian" minlength="6" autocomplete="new-password" required></div>
                <div class="col-md-6"><label class="lbl" for="baru_confirmation">Ulangi Password Baru</label><input type="password" id="baru_confirmation" name="baru_confirmation" class="isian" minlength="6" autocomplete="new-password" required></div>
            </div>
            <button class="btn btn-hijau">Ubah Password</button>
        </form>
    </div>

    <div class="col-lg-6">
        <div class="kartu kartu-pad mb-3">
            <h2 class="judul-kartu">Backup &amp; Pemeliharaan Database</h2>
            <p class="sub-kartu">Cadangkan seluruh data transaksi, barang, dan user untuk mencegah kehilangan data.</p>
            <div class="info-biru mb-3">
                @if ($terakhir)
                <div>&bull; <b>Backup Terakhir:</b> {{ $terakhir['waktu']->format('d/m/Y • H:i') }} WIB</div>
                <div>&bull; <b>Status:</b> Berhasil disimpan di server lokal</div>
                @else
                <div>&bull; <b>Backup Terakhir:</b> belum pernah</div>
                <div>&bull; <b>Status:</b> klik "Backup Database Sekarang" untuk membuat cadangan pertama</div>
                @endif
            </div>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <form method="post" action="{{ route('pengaturan.backup') }}">@csrf<button class="btn btn-hijau"><i class="bi bi-cloud-arrow-up"></i> Backup Database Sekarang</button></form>
                @if ($terakhir)<a class="btn btn-garis" href="{{ route('pengaturan.unduh', $terakhir['nama']) }}"><i class="bi bi-download"></i> Unduh File Backup (.sql)</a>
                @else<button class="btn btn-garis" disabled><i class="bi bi-download"></i> Unduh File Backup (.sql)</button>@endif
            </div>
            <div class="kotak-tabel gulir"><table class="tabel">
                <thead><tr><th>Tanggal &amp; Waktu</th><th>Nama File</th><th class="kanan">Aksi</th></tr></thead>
                <tbody>
                @forelse ($riwayat as $b)
                <tr><td>{{ $b['waktu']->format('d/m/Y • H:i') }}</td><td>{{ $b['nama'] }}</td><td class="kanan"><a class="btn btn-garis btn-sm" href="{{ route('pengaturan.unduh', $b['nama']) }}"><i class="bi bi-download"></i> Unduh</a></td></tr>
                @empty
                <tr><td colspan="3" class="kosong">Belum ada file backup.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>

        <form method="post" action="{{ route('pengaturan.struk') }}" class="kartu kartu-pad">
            @csrf
            <h2 class="judul-kartu mb-3">Konfigurasi Cetak Struk &amp; Kasir</h2>
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" role="switch" id="cetak_otomatis" name="cetak_otomatis" value="1" @checked($p->cetak_otomatis)><label class="form-check-label" for="cetak_otomatis">Cetak Struk Otomatis setelah transaksi</label></div>
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" role="switch" id="tampil_pajak" name="tampil_pajak" value="1" @checked($p->tampil_pajak)><label class="form-check-label" for="tampil_pajak">Tampilkan Pajak / Biaya Layanan (0%)</label></div>
            <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="qris_aktif" name="qris_aktif" value="1" @checked($p->qris_aktif)><label class="form-check-label" for="qris_aktif">Aktifkan Metode Pembayaran QRIS</label></div>
            <label class="lbl" for="footer_struk">Footer Struk</label>
            <input id="footer_struk" name="footer_struk" maxlength="255" value="{{ old('footer_struk', $p->footer_struk) }}" class="isian mb-3">
            <button class="btn btn-hijau">Simpan Konfigurasi</button>
        </form>
    </div>
</div>
@endsection
