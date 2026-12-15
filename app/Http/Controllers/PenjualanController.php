<?php
namespace App\Http\Controllers;
use App\Models\{Barang, Pelanggan, Pengaturan, Transaksi};
use App\Support\{Csv, Saring};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Validation\Rule;

class PenjualanController extends Controller
{
    public function index(Request $r)
    {
        $data = $this->saring($r)->orderByDesc('id_transaksi')->paginate(10)->withQueryString();
        $hari = fn () => DB::table('transaksi')->whereDate('tanggal', today());
        $ringkas = [
            'total' => Transaksi::count(),
            'omset' => (float) $hari()->sum('total_bayar'),
            'tunai' => (float) $hari()->where('metode', '!=', 'QRIS')->sum('total_bayar'),
            'qris' => (float) $hari()->where('metode', 'QRIS')->sum('total_bayar'),
        ];
        return view('penjualan.index', compact('data', 'ringkas'));
    }

    public function create()
    {
        return view('penjualan.form', [
            'pelanggan' => Pelanggan::orderBy('nama_pelanggan')->get(),
            'barang' => Barang::where('stok', '>', 0)->orderBy('nama_barang')->get(),
            'qris' => (bool) (Pengaturan::value('qris_aktif') ?? true),
        ]);
    }

    public function store(Request $r)
    {
        $qris = (bool) (Pengaturan::value('qris_aktif') ?? true);
        $d = $r->validate(['id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_barang' => 'required|exists:barang,id_barang', 'jumlah_barang' => 'required|integer|min:1',
            'metode' => ['required', Rule::in($qris ? ['Tunai', 'QRIS'] : ['Tunai'])]]);

        $t = DB::transaction(function () use ($d) {
            $b = Barang::lockForUpdate()->findOrFail($d['id_barang']);
            if ($b->stok < $d['jumlah_barang']) return null;
            $no = (int) substr(Transaksi::lockForUpdate()->orderByDesc('id_transaksi')->value('kode_transaksi') ?? 'TRX000', 3) + 1;
            $b->decrement('stok', $d['jumlah_barang']);
            return Transaksi::create(['kode_transaksi' => sprintf('TRX%03d', $no), 'tanggal' => today(), 'waktu' => now()->format('H:i:s'),
                'id_pelanggan' => $d['id_pelanggan'], 'id_user' => Auth::id(), 'nama_barang' => $b->nama_barang,
                'jumlah_barang' => $d['jumlah_barang'], 'harga_satuan' => $b->harga_jual, 'metode' => $d['metode'],
                'total_bayar' => $b->harga_jual * $d['jumlah_barang']]);
        });
        if (!$t) return back()->withErrors(['stok' => 'Stok tidak cukup'])->withInput();

        // pengaturan "Cetak Struk Otomatis": langsung buka struk dan dialog cetak
        if (Pengaturan::value('cetak_otomatis')) return redirect()->route('penjualan.struk', [$t->id_transaksi, 'cetak' => 1]);
        return redirect()->route('penjualan.index')->with('sukses', 'Transaksi '.$t->kode_transaksi.' disimpan');
    }

    public function show($id)
    {
        return view('penjualan.detail', ['t' => Transaksi::with('user', 'pelanggan')->findOrFail($id)]);
    }

    public function struk(Request $r, $id)
    {
        return view('nota', ['t' => Transaksi::with('user', 'pelanggan')->findOrFail($id),
            'kembali' => route('penjualan.index'), 'cetak' => $r->boolean('cetak')]);
    }

    public function ekspor(Request $r)
    {
        $baris = $this->saring($r)->with('pelanggan')->orderBy('id_transaksi')->get()->map(fn ($t) => [
            $t->kode_transaksi, $t->tanggal->format('d/m/Y'), $t->waktu ? substr($t->waktu, 0, 5) : '',
            $t->user->nama_user ?? '-', $t->pelanggan->nama_pelanggan ?? '-', $t->nama_barang, $t->jumlah_barang,
            (float) $t->harga_satuan, $t->metode ?? 'Tunai', (float) $t->total_bayar]);
        return Csv::unduh('riwayat_penjualan_'.date('Ymd').'.csv',
            ['Kode', 'Tanggal', 'Waktu', 'Kasir', 'Pelanggan', 'Barang', 'Jumlah', 'Harga Satuan', 'Metode', 'Total'], $baris);
    }

    private function saring(Request $r)
    {
        $q = Transaksi::with('user');
        if (($kata = Saring::teks($r, 'q')) !== '') {
            $q->where(fn ($w) => $w->where('kode_transaksi', 'like', '%'.$kata.'%')
                ->orWhere('nama_barang', 'like', '%'.$kata.'%')
                ->orWhereHas('user', fn ($u) => $u->where('nama_user', 'like', '%'.$kata.'%'))
                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', '%'.$kata.'%')));
        }
        if ($awal = Saring::tanggal($r, 'awal')) $q->whereDate('tanggal', '>=', $awal);
        if ($akhir = Saring::tanggal($r, 'akhir')) $q->whereDate('tanggal', '<=', $akhir);
        if ($metode = Saring::pilih($r, 'metode', ['Tunai', 'QRIS'])) $q->where('metode', $metode);
        return $q;
    }
}
