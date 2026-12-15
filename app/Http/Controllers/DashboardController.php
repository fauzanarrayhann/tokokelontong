<?php
namespace App\Http\Controllers;
use App\Models\{User, Barang, Transaksi};
use App\Support\Saring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class DashboardController extends Controller
{
    public function __invoke(Request $r)
    {
        if (Auth::user()->can('pembeli')) return redirect()->route('toko.index');

        $hariIni = today();
        $opsi = ['hari' => 'Hari ini ('.$hariIni->copy()->locale('id')->translatedFormat('j M Y').')',
            'minggu' => '7 hari terakhir', 'bulan' => '30 hari terakhir', 'semua' => 'Semua waktu'];
        $periode = Saring::pilih($r, 'periode', array_keys($opsi), 'hari');
        $hari = ['hari' => 1, 'minggu' => 7, 'bulan' => 30, 'semua' => 0][$periode];
        $awal = $hari ? $hariIni->copy()->subDays($hari - 1) : null;

        $trx = fn () => DB::table('transaksi')->when($awal, fn ($q) => $q->whereBetween('tanggal', [$awal->toDateString(), $hariIni->toDateString()]));
        $total = (float) $trx()->sum('total_bayar');
        $jmlTrx = $trx()->count();

        // perbandingan dengan periode sebelumnya yang sama panjang
        $banding = null;
        if ($awal) {
            $lalu = (float) DB::table('transaksi')->whereBetween('tanggal',
                [$awal->copy()->subDays($hari)->toDateString(), $awal->copy()->subDay()->toDateString()])->sum('total_bayar');
            $banding = $lalu > 0 ? round(($total - $lalu) / $lalu * 100, 1) : null;
        }

        // grafik mini: penjualan 7 hari terakhir
        $per = DB::table('transaksi')->whereBetween('tanggal', [$hariIni->copy()->subDays(6)->toDateString(), $hariIni->toDateString()])
            ->selectRaw('tanggal, SUM(total_bayar) AS jumlah')->groupBy('tanggal')->pluck('jumlah', 'tanggal');
        $spark = [];
        for ($i = 6; $i >= 0; $i--) $spark[] = (float) ($per[$hariIni->copy()->subDays($i)->toDateString()] ?? 0);

        // jam sibuk: jumlah transaksi per jam (hanya transaksi yang punya catatan jam)
        $jamRaw = $trx()->whereNotNull('waktu')->selectRaw('HOUR(waktu) AS jam, COUNT(*) AS n')->groupBy('jam')->pluck('n', 'jam');
        $dari = min(8, (int) ($jamRaw->keys()->min() ?? 8));
        $sampai = max(20, (int) ($jamRaw->keys()->max() ?? 20));
        $jam = [];
        for ($j = $dari; $j <= $sampai; $j++) $jam[$j] = (int) ($jamRaw[$j] ?? 0);

        $batas = Barang::STOK_MENIPIS;
        return view('dashboard', [
            'opsi' => $opsi, 'periode' => $periode, 'total' => $total, 'banding' => $banding,
            'bandingKe' => ['hari' => 'kemarin', 'minggu' => '7 hari sebelumnya', 'bulan' => '30 hari sebelumnya', 'semua' => ''][$periode],
            'spark' => $spark, 'jam' => $jam,
            'jmlBarang' => Barang::count(), 'jmlMenipis' => Barang::where('stok', '<', $batas)->count(),
            'jmlTrx' => $jmlTrx, 'rataTrx' => $jmlTrx ? $total / $jmlTrx : 0,
            'jmlUser' => User::count(), 'kasirAktif' => User::where('level_user', 'kasir')->where('status', 'Aktif')->count(),
            'data' => Transaksi::with('user')->orderByDesc('id_transaksi')->limit(5)->get(),
            'menipis' => Barang::where('stok', '<', $batas)->orderBy('stok')->limit(5)->get(),
        ]);
    }
}
