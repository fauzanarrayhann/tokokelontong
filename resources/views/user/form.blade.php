@extends('layouts.app')
@section('bagian', 'Manajemen User')
@section('halaman', $u->exists ? 'Ubah User' : 'Tambah User')
@section('isi')
<div class="kepala-halaman"><div><h1 class="judul-halaman">{{ $u->exists ? 'Ubah' : 'Tambah' }} User</h1><p class="sub-halaman">Atur data akun, peran, dan status pengguna.</p></div>
    <a href="{{ route('user.index') }}" class="btn btn-garis"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="post" class="kartu kartu-pad form-lebar" action="{{ $u->exists ? route('user.update', $u->id_user) : route('user.store') }}">
    @csrf @if ($u->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="lbl" for="nama_user">Nama Pengguna</label><input id="nama_user" name="nama_user" value="{{ old('nama_user', $u->nama_user) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="username">Username</label><input id="username" name="username" value="{{ old('username', $u->username) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $u->email) }}" class="isian"></div>
        <div class="col-md-6"><label class="lbl" for="password">Password{{ $u->exists ? ' (kosongkan jika tidak diubah)' : '' }}</label><input id="password" type="password" name="password" class="isian" autocomplete="new-password"></div>
        <div class="col-md-6"><label class="lbl" for="level_user">Peran (Role)</label>
            <select id="level_user" name="level_user" class="form-select isian">@foreach (['kasir' => 'Kasir', 'admin' => 'Administrator', 'pembeli' => 'Pembeli'] as $k => $label)<option value="{{ $k }}" @selected(old('level_user', $u->level_user) === $k)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="lbl" for="status">Status</label>
            <select id="status" name="status" class="form-select isian">@foreach (['Aktif', 'Nonaktif'] as $s)<option value="{{ $s }}" @selected(old('status', $u->status ?? 'Aktif') === $s)>{{ $s }}</option>@endforeach</select></div>
    </div>
    <div class="mt-4"><button class="btn btn-hijau"><i class="bi bi-check2"></i> Simpan</button></div>
</form>
@endsection
