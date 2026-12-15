@extends('layouts.app')
@section('bagian', 'Manajemen User')
@section('halaman', 'Pengguna & Hak Akses')
@section('cari_aksi', route('user.index'))
@section('cari_hint', 'Cari pengguna, email, role, atau status...')
@section('isi')
@php $kelasPeran = ['admin' => 'p-admin', 'kasir' => 'p-kasir', 'pembeli' => 'p-pembeli']; $namaPeran = ['admin' => 'Administrator', 'kasir' => 'Kasir', 'pembeli' => 'Pembeli']; @endphp
<div class="kepala-halaman">
    <div><h1 class="judul-halaman">Manajemen Pengguna (User)</h1><p class="sub-halaman">Kelola akun pengguna, peran (role), hak akses sistem kasir, dan status aktif staf toko.</p></div>
    <div class="aksi-halaman tanpa-cetak">
        <a href="{{ route('user.create') }}" class="btn btn-hijau"><i class="bi bi-plus-lg"></i> Tambah User Baru</a>
        <a href="{{ route('user.ekspor') }}" class="btn btn-garis"><i class="bi bi-download"></i> Ekspor Daftar User</a>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Total Pengguna</div><div class="stat-nilai">{{ $stat['total'] }} Akun</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Administrator</div><div class="stat-nilai">{{ $stat['admin'] }} Admin</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Kasir</div><div class="stat-nilai">{{ $stat['kasir'] }} Kasir</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="kartu stat"><div class="stat-label">Status Aktif</div><div class="stat-nilai">{{ $stat['aktif'] }} Aktif</div></div></div>
</div>
<div class="kartu kartu-pad">
    <form method="get" class="saring mb-3 tanpa-cetak">
        <div class="cari-kecil"><i class="bi bi-search"></i><input name="q" value="{{ request('q') }}" class="isian" placeholder="Cari nama, email, atau role..." aria-label="Cari user"></div>
        <select name="peran" class="form-select pilih ms-auto" onchange="this.form.submit()" aria-label="Peran">
            <option value="">Semua Peran (Role)</option>
            @foreach ($namaPeran as $k => $label)<option value="{{ $k }}" @selected(request('peran') === $k)>{{ $label }}</option>@endforeach
        </select>
        <select name="status" class="form-select pilih" onchange="this.form.submit()" aria-label="Status">
            <option value="">Semua Status (Aktif)</option>
            @foreach (['Aktif', 'Nonaktif'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach
        </select>
    </form>
    <div class="kotak-tabel gulir"><table class="tabel">
        <thead><tr><th>No</th><th>Foto</th><th>Nama Pengguna</th><th>Email</th><th>Peran (Role)</th><th>Status</th><th>Terakhir Login</th><th class="kanan">Aksi</th></tr></thead>
        <tbody>
        @forelse ($data as $u)
        <tr><td>{{ $data->firstItem() + $loop->index }}</td>
            <td><span class="avatar avatar-lg av-{{ $u->id_user % 5 }}">{{ strtoupper(mb_substr($u->nama_user, 0, 1)) }}</span></td>
            <td>{{ $u->nama_user }}</td><td>{{ $u->email }}</td>
            <td><span class="lencana {{ $kelasPeran[$u->level_user] ?? 'p-lain' }}">{{ $namaPeran[$u->level_user] ?? ucfirst($u->level_user) }}</span></td>
            <td><span class="lencana {{ $u->status === 'Aktif' ? 'l-hijau' : 'l-abu' }}">{{ $u->status }}</span></td>
            <td>{{ $u->terakhir_login ? $u->terakhir_login->format('d/m/Y • H:i') : '-' }}</td>
            <td><div class="aksi">
                <a class="btn btn-garis btn-sm" href="{{ route('user.edit', $u->id_user) }}"><i class="bi bi-pencil"></i> Edit</a>
                <form method="post" action="{{ route('user.destroy', $u->id_user) }}" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-garis btn-sm bahaya"><i class="bi bi-trash"></i> Hapus</button></form>
            </div></td></tr>
        @empty
        <tr><td colspan="8" class="kosong">Tidak ada pengguna yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.paging', ['data' => $data, 'satuan' => 'Pengguna'])
</div>
@endsection
