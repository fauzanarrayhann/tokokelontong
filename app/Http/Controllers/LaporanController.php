<?php
namespace App\Http\Controllers;
use App\Models\{Barang, Pembelian, Transaksi, User};
use App\Support\{Csv, Saring};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        [$awal, $akhir] = $this->rentang($r);
        $jual = fn () => DB::table('transaksi')->whereBetween('tanggal', [$awal, $akhir]);
        $beli = fn () => DB::table('pembelian')->whereBetween('tanggal', [$awal, $akhir]);

        $penjualan = (float) $jual()->sum('total_bayar');
        $qris = (float) $jual()->where('metode', 'QRIS')->sum('total_bayar');
        $pembelian = (float) $beli()->sum('total');
        $persenQris = $penjualan > 0 ? (int) round($qris / $penjualan * 100) : 0;

        $harian = $jual()->selectRaw("tanggal, COUNT(*) AS trx,
                SUM(CASE WHEN metode = 'QRIS' THEN 0 ELSE total_bayar END) AS tunai,
                SUM(CASE WHEN metode = 'QRIS' THEN total_bayar ELSE 0 END) AS qris,
                SUM(total_bayar) AS total")
            ->groupBy('tanggal')->orderByDesc('tanggal')->limit(10)->get();

        return view('laporan', [
            'awal' => $awal, 'akhir' => $akhir,
            'penjualan' => $penjualan, 'trxJual' => $jual()->count(),
            'pembelian' => $pembelian, 'trxBeli' => $beli()->count(),
            'jmlProduk' => Barang::count(), 'asetStok' => (float) Barang::sum(DB::raw('stok * harga_beli')),
            'jmlUser' => User::count(), 'kasirHariIni' => User::where('level_user', 'kasir')->whereDate('terakhir_login', today())->count(),
            'persenQris' => $persenQris, 'persenTunai' => $penjualan > 0 ? 100 - $persenQris : 0,
            'harian' => $harian,
        ]);
    }

    // ?format=csv -> unduh Excel (CSV) | ?cetak=1 -> buka dialog cetak / simpan PDF | tanpa keduanya -> pratinjau
    public function cetak(Request $r, $jenis)
    {
        [$awal, $akhir] = $this->rentang($r);
        $lap = $this->susun($jenis, $awal, $akhir);
        if ($r->query('format') === 'csv') {
            return Csv::unduh('laporan_'.$jenis.'_'.date('Ymd').'.csv', $lap['kolom'], $lap['baris']);
        }
        return view('cetak', $lap + ['awal' => $awal, 'akhir' => $akhir, 'otomatis' => $r->boolean('cetak')]);
    }

    private function rentang(Request $r): array
    {
        $awal = Saring::tanggal($r, 'awal') ?? date('Y-01-01');
        $akhir = Saring::tanggal($r, 'akhir') ?? date('Y-m-d');
        return $awal > $akhir ? [$akhir, $awal] : [$awal, $akhir];
    }

    private function susun(string $jenis, string $awal, string $akhir): array
    {
        $rentang = [$awal, $akhir];
        switch ($jenis) {
            case 'penjualan':
                $d = Transaksi::with('user')->whereBetween('tanggal', $rentang)->orderBy('tanggal')->orderBy('id_transaksi')->get();
                return ['judul' => 'Laporan Penjualan', 'periode' => true,
                    'kolom' => ['Kode', 'Tanggal', 'Kasir', 'Barang', 'Jumlah', 'Metode', 'Total'], 'uang' => [6],
                    'baris' => $d->map(fn ($t) => [$t->kode_transaksi, $t->tanggal->format('d/m/Y'), $t->user->nama_user ?? '-',
                        $t->nama_barang, $t->jumlah_barang, $t->metode ?? 'Tunai', (float) $t->total_bayar])->all(),
                    'total' => ['Total Omzet', (float) $d->sum('total_bayar')]];
            case 'pembelian':
                $d = Pembelian::whereBetween('tanggal', $rentang)->orderBy('tanggal')->orderBy('id')->get();
                return ['judul' => 'Laporan Pembelian & Restok', 'periode' => true,
                    'kolom' => ['Kode', 'Tanggal', 'Supplier', 'Barang', 'Jumlah', 'Harga Satuan', 'Total'], 'uang' => [5, 6],
                    'baris' => $d->map(fn ($p) => ['PB'.str_pad($p->id, 3, '0', STR_PAD_LEFT), $p->tanggal->format('d/m/Y'), $p->supplier,
                        $p->nama_barang, $p->jumlah, (float) $p->harga_beli, (float) $p->total])->all(),
                    'total' => ['Total Belanja', (float) $d->sum('total')]];
            case 'stok':
                $d = Barang::orderBy('kode_barang')->get();
                return ['judul' => 'Laporan Stok & Inventaris', 'periode' => false,
                    'kolom' => ['Kode', 'Nama Barang', 'Kategori', 'Stok', 'Harga Beli', 'Harga Jual', 'Nilai Stok'], 'uang' => [4, 5, 6],
                    'baris' => $d->map(fn ($b) => [$b->kode_barang, $b->nama_barang, $b->kategori ?? '-', $b->stok,
                        (float) $b->harga_beli, (float) $b->harga_jual, (float) $b->stok * (float) $b->harga_beli])->all(),
                    'total' => ['Total Aset Stok', (float) $d->sum(fn ($b) => $b->stok * $b->harga_beli)]];
            case 'user':
                $d = User::orderBy('id_user')->get();
                return ['judul' => 'Laporan Aktivitas User', 'periode' => false,
                    'kolom' => ['Nama', 'Email', 'Peran', 'Status', 'Terakhir Login'], 'uang' => [],
                    'baris' => $d->map(fn ($u) => [$u->nama_user, $u->email, ucfirst($u->level_user), $u->status,
                        $u->terakhir_login ? $u->terakhir_login->format('d/m/Y H:i') : '-'])->all(),
                    'total' => null];
        }
        abort(404);
    }
}
