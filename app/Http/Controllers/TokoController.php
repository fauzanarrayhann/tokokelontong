<?php
namespace App\Http\Controllers;
use App\Models\{Barang, Pelanggan, Transaksi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Halaman untuk akun berlevel "pembeli": lihat barang, beli, dan lihat riwayat belanja sendiri.
class TokoController extends Controller
{
    public function index(Request $r)
    {
        $barang = Barang::where('stok', '>', 0)
            ->where('nama_barang', 'like', '%'.$r->q.'%')
            ->orderBy('nama_barang')->paginate(12)->withQueryString();
        return view('toko.index', compact('barang'));
    }

    public function beli(Request $r)
    {
        $d = $r->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'jumlah_barang' => 'required|integer|min:1|max:9999',
        ], [
            'id_barang.exists' => 'Barang tidak ditemukan.',
            'jumlah_barang.required' => 'Jumlah wajib diisi.',
            'jumlah_barang.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah_barang.min' => 'Jumlah minimal 1.',
            'jumlah_barang.max' => 'Jumlah terlalu besar.',
        ]);
        $pelanggan = $this->pelanggan($r->user());

        $t = DB::transaction(function () use ($d, $pelanggan, $r) {
            $b = Barang::lockForUpdate()->findOrFail($d['id_barang']);
            if ($b->stok < $d['jumlah_barang']) {
                throw ValidationException::withMessages(['jumlah_barang' => $b->stok < 1
                    ? $b->nama_barang.' sudah habis.'
                    : 'Stok '.$b->nama_barang.' tinggal '.$b->stok.'. Kurangi jumlah pembelian.']);
            }
            // baris transaksi terakhir dikunci supaya dua pembeli tidak mendapat kode yang sama
            $no = (int) substr(Transaksi::lockForUpdate()->orderByDesc('id_transaksi')->value('kode_transaksi') ?? 'TRX000', 3) + 1;
            $b->decrement('stok', $d['jumlah_barang']);
            return Transaksi::create([
                'kode_transaksi' => sprintf('TRX%03d', $no), 'tanggal' => today(),
                'id_pelanggan' => $pelanggan->id_pelanggan, 'id_user' => $r->user()->id_user,
                'nama_barang' => $b->nama_barang, 'jumlah_barang' => $d['jumlah_barang'], 'metode' => 'Tunai', 'waktu' => now()->format('H:i:s'),
                'harga_satuan' => $b->harga_jual, 'total_bayar' => $b->harga_jual * $d['jumlah_barang'],
            ]);
        });

        return redirect()->route('toko.riwayat')->with('sukses',
            'Pembelian berhasil. Kode transaksi '.$t->kode_transaksi.', total Rp '.number_format($t->total_bayar, 0, ',', '.').'.');
    }

    public function riwayat(Request $r)
    {
        $data = Transaksi::where('id_pelanggan', $this->pelanggan($r->user())->id_pelanggan)
            ->orderByDesc('id_transaksi')->paginate(10);
        return view('toko.riwayat', compact('data'));
    }

    public function nota(Request $r, $id)
    {
        // hanya nota milik pembeli ini; nota orang lain menghasilkan 404
        $t = Transaksi::where('id_pelanggan', $this->pelanggan($r->user())->id_pelanggan)->findOrFail($id);
        return view('nota', ['t' => $t, 'kembali' => route('toko.riwayat')]);
    }

    // Data pelanggan milik akun ini. Dibuat otomatis jika akun dibuat admin lewat menu User.
    private function pelanggan($user): Pelanggan
    {
        return Pelanggan::firstOrCreate(['id_user' => $user->id_user],
            ['nama_pelanggan' => $user->nama_user, 'no_hp' => '-', 'alamat' => '-']);
    }
}
