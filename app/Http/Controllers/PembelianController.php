<?php
namespace App\Http\Controllers;
use App\Models\{Barang, Pembelian};
use App\Support\{Csv, Saring};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $r)
    {
        return view('pembelian', [
            'data' => $this->saring($r)->orderByDesc('id')->paginate(8)->withQueryString(),
            'barang' => Barang::orderBy('nama_barang')->get(),
            'supplier' => Pembelian::select('supplier')->distinct()->orderBy('supplier')->pluck('supplier'),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['tanggal' => 'required|date', 'supplier' => 'required|max:100',
            'id_barang' => 'required|exists:barang,id_barang', 'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0']);
        DB::transaction(function () use ($d) {
            $b = Barang::lockForUpdate()->findOrFail($d['id_barang']);
            $b->update(['stok' => $b->stok + $d['jumlah'], 'harga_beli' => $d['harga_beli']]);
            unset($d['id_barang']);
            Pembelian::create($d + ['nama_barang' => $b->nama_barang, 'total' => $d['jumlah'] * $d['harga_beli']]);
        });
        return back()->with('sukses', 'Pembelian disimpan, stok bertambah');
    }

    public function edit($id) { return view('pembelian_ubah', ['p' => Pembelian::findOrFail($id)]); }

    // mengubah jumlah ikut menyesuaikan stok barang
    public function update(Request $r, $id)
    {
        $d = $r->validate(['tanggal' => 'required|date', 'supplier' => 'required|max:100',
            'jumlah' => 'required|integer|min:1', 'harga_beli' => 'required|numeric|min:0']);
        $p = Pembelian::findOrFail($id);
        $gagal = DB::transaction(function () use ($d, $p) {
            $b = Barang::where('nama_barang', $p->nama_barang)->lockForUpdate()->first();
            $selisih = $d['jumlah'] - $p->jumlah;
            if ($b) {
                if ($b->stok + $selisih < 0) return 'Jumlah tidak bisa dikurangi sebanyak itu: stok saat ini '.$b->stok.' (sebagian barang sudah terjual).';
                $b->update(['stok' => $b->stok + $selisih]);
            } elseif ($selisih != 0) {
                return 'Barang "'.$p->nama_barang.'" sudah tidak ada, jadi jumlah tidak bisa diubah.';
            }
            $p->update($d + ['total' => $d['jumlah'] * $d['harga_beli']]);
            return null;
        });
        if ($gagal) return back()->withErrors(['jumlah' => $gagal])->withInput();
        return redirect()->route('pembelian.index')->with('sukses', 'Pembelian diperbarui');
    }

    // menghapus pembelian ikut mengurangi stok barang
    public function destroy($id)
    {
        $p = Pembelian::findOrFail($id);
        $gagal = DB::transaction(function () use ($p) {
            $b = Barang::where('nama_barang', $p->nama_barang)->lockForUpdate()->first();
            if ($b) {
                if ($b->stok < $p->jumlah) return 'Pembelian tidak bisa dihapus: stok saat ini ('.$b->stok.') lebih kecil dari jumlah pembelian ('.$p->jumlah.'), barang sudah terjual.';
                $b->decrement('stok', $p->jumlah);
            }
            $p->delete();
            return null;
        });
        if ($gagal) return back()->withErrors(['pembelian' => $gagal]);
        return back()->with('sukses', 'Pembelian dihapus, stok dikurangi');
    }

    public function ekspor(Request $r)
    {
        $baris = $this->saring($r)->orderBy('id')->get()->map(fn ($p) => [
            'PB'.str_pad($p->id, 3, '0', STR_PAD_LEFT), $p->tanggal->format('d/m/Y'), $p->supplier, $p->nama_barang,
            $p->jumlah, (float) $p->harga_beli, (float) $p->total]);
        return Csv::unduh('riwayat_pembelian_'.date('Ymd').'.csv',
            ['Kode', 'Tanggal', 'Supplier', 'Nama Barang', 'Jumlah', 'Harga Satuan', 'Total'], $baris);
    }

    private function saring(Request $r)
    {
        $q = Pembelian::query();
        if (($kata = Saring::teks($r, 'q')) !== '') {
            $q->where(fn ($w) => $w->where('supplier', 'like', '%'.$kata.'%')->orWhere('nama_barang', 'like', '%'.$kata.'%'));
        }
        match (Saring::pilih($r, 'rentang', ['bulan', '30hari'])) {
            'bulan' => $q->whereBetween('tanggal', [today()->startOfMonth()->toDateString(), today()->endOfMonth()->toDateString()]),
            '30hari' => $q->where('tanggal', '>=', today()->subDays(29)->toDateString()),
            default => null,
        };
        return $q;
    }
}
