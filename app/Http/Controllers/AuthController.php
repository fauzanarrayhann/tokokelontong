<?php
namespace App\Http\Controllers;
use App\Models\{User, Barang, Pelanggan, Transaksi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($d + ['status' => 'Aktif'])) {
            return back()->withErrors(['email' => 'Email atau password salah.']);
        }
        $r->session()->regenerate();
        User::where('id_user', Auth::id())->update(['terakhir_login' => now()]);
        return redirect()->route(Auth::user()->can('pembeli') ? 'toko.index' : 'dashboard');
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
