<?php
namespace App\Http\Controllers;
use App\Models\{User, Barang, Pelanggan, Transaksi, Pembelian, Pengaturan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Process};

class PelangganController extends Controller
{
    public function index() { return view('pelanggan', ['data' => Pelanggan::paginate(10)]); }
    public function store(Request $r)
    {
        Pelanggan::create($r->validate(['nama_pelanggan' => 'required|max:100', 'no_hp' => 'required|max:20', 'alamat' => 'required']));
        return back()->with('sukses', 'Pelanggan disimpan');
    }
}
