<?php
namespace App\Http\Controllers;
use App\Models\{User, Transaksi};
use App\Support\{Csv, Saring};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $q = User::query();
        if (($kata = Saring::teks($r, 'q')) !== '') {
            $q->where(fn ($w) => $w->where('nama_user', 'like', '%'.$kata.'%')->orWhere('email', 'like', '%'.$kata.'%')
                ->orWhere('level_user', 'like', '%'.$kata.'%'));
        }
        if ($peran = Saring::pilih($r, 'peran', ['admin', 'kasir', 'pembeli'])) $q->where('level_user', $peran);
        if ($status = Saring::pilih($r, 'status', ['Aktif', 'Nonaktif'])) $q->where('status', $status);

        return view('user.index', [
            'data' => $q->orderBy('id_user')->paginate(10)->withQueryString(),
            'stat' => ['total' => User::count(), 'admin' => User::where('level_user', 'admin')->count(),
                'kasir' => User::where('level_user', 'kasir')->count(), 'aktif' => User::where('status', 'Aktif')->count()],
        ]);
    }

    public function create() { return view('user.form', ['u' => new User]); }
    public function edit($id) { return view('user.form', ['u' => User::findOrFail($id)]); }
    public function store(Request $r) { return $this->simpan($r, new User); }
    public function update(Request $r, $id) { return $this->simpan($r, User::findOrFail($id)); }

    public function destroy($id)
    {
        if ($id == Auth::id() || Transaksi::where('id_user', $id)->exists()) {
            return back()->withErrors(['user' => 'Akun ini sedang dipakai atau punya transaksi. Ubah status jadi Nonaktif.']);
        }
        User::findOrFail($id)->delete();
        return back()->with('sukses', 'User dihapus');
    }

    public function ekspor()
    {
        $baris = User::orderBy('id_user')->get()->map(fn ($u) => [$u->nama_user, $u->username, $u->email, ucfirst($u->level_user),
            $u->status, $u->terakhir_login ? $u->terakhir_login->format('d/m/Y H:i') : '']);
        return Csv::unduh('daftar_user_'.date('Ymd').'.csv', ['Nama', 'Username', 'Email', 'Peran', 'Status', 'Terakhir Login'], $baris);
    }

    private function simpan(Request $r, User $u)
    {
        $unik = ','.($u->id_user ?? 'NULL').',id_user';
        $d = $r->validate(['nama_user' => 'required|max:100', 'username' => 'required|max:50|unique:users,username'.$unik,
            'email' => 'required|email|unique:users,email'.$unik, 'password' => ($u->exists ? 'nullable' : 'required').'|min:6',
            'level_user' => 'required|in:admin,kasir,pembeli', 'status' => 'required|in:Aktif,Nonaktif']);
        if (empty($d['password'])) unset($d['password']);
        $u->fill($d)->save();
        return redirect()->route('user.index')->with('sukses', 'User disimpan');
    }
}
