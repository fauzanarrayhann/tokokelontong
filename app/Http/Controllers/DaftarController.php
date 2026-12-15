<?php
namespace App\Http\Controllers;
use App\Models\{User, Pelanggan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DaftarController extends Controller
{
    public function __invoke(Request $r)
    {
        $pembeli = $r->input('jenis') !== 'kasir';
        $d = $r->validate([
            'jenis' => 'required|in:pembeli,kasir',
            'nama_user' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users',
            'no_hp' => [Rule::requiredIf($pembeli), 'nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'alamat' => [Rule::requiredIf($pembeli), 'nullable', 'max:255'],
            'password' => 'required|min:6|confirmed',
        ], [
            'required' => ':attribute wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'no_hp.regex' => 'No HP hanya boleh berisi angka (8-20 digit).',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], [
            'nama_user' => 'Nama', 'no_hp' => 'No HP', 'alamat' => 'Alamat', 'email' => 'Email', 'password' => 'Password',
        ]);

        DB::transaction(function () use ($d, $pembeli) {
            $u = User::create([
                'nama_user' => $d['nama_user'], 'username' => $this->username($d['email']), 'email' => $d['email'],
                'password' => $d['password'],
                'level_user' => $pembeli ? 'pembeli' : 'kasir',
                'status' => $pembeli ? 'Aktif' : 'Nonaktif',
            ]);
            if ($pembeli) {
                // nama yang diketik pembeli langsung masuk ke tabel pelanggan
                Pelanggan::create(['id_user' => $u->id_user, 'nama_pelanggan' => $d['nama_user'],
                    'no_hp' => $d['no_hp'], 'alamat' => $d['alamat']]);
            }
        });

        return redirect()->route('login')->with('sukses', $pembeli
            ? 'Akun berhasil dibuat. Silakan login untuk mulai belanja.'
            : 'Akun dibuat. Tunggu diaktifkan admin.');
    }

    // username dibuat otomatis dari email (login memakai email), dijamin unik
    private function username(string $email): string
    {
        $dasar = Str::limit(Str::slug(Str::before($email, '@'), '_'), 40, '') ?: 'user';
        $nama = $dasar;
        for ($i = 2; User::where('username', $nama)->exists(); $i++) $nama = $dasar.$i;
        return $nama;
    }
}
