<?php
namespace App\Http\Controllers;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Process;

class PengaturanController extends Controller
{
    public function index()
    {
        $berkas = glob(storage_path('app/backups/backup_db_*.sql')) ?: [];
        rsort($berkas); // nama berisi tanggal & jam, jadi yang terbaru di atas
        $riwayat = array_map(fn ($f) => ['nama' => basename($f), 'waktu' => Carbon::createFromTimestamp(filemtime($f))],
            array_slice($berkas, 0, 5));
        return view('pengaturan', ['p' => Pengaturan::first(), 'riwayat' => $riwayat]);
    }

    public function profil(Request $r)
    {
        Pengaturan::first()->update($r->validate(['nama_toko' => 'required|max:100', 'alamat' => 'nullable|max:255',
            'telepon' => 'nullable|max:30', 'pemilik' => 'nullable|max:100']));
        return back()->with('sukses', 'Profil disimpan');
    }

    public function password(Request $r)
    {
        $r->validate(['lama' => 'required|current_password', 'baru' => 'required|min:6|confirmed']);
        $r->user()->update(['password' => $r->baru]);
        return back()->with('sukses', 'Password diubah');
    }

    // Konfigurasi cetak struk & kasir (dipakai di halaman Transaksi Baru dan struk)
    public function struk(Request $r)
    {
        $d = $r->validate(['footer_struk' => 'nullable|max:255']);
        Pengaturan::first()->update([
            'cetak_otomatis' => $r->boolean('cetak_otomatis'), 'tampil_pajak' => $r->boolean('tampil_pajak'),
            'qris_aktif' => $r->boolean('qris_aktif'), 'footer_struk' => $d['footer_struk'] ?? '']);
        return back()->with('sukses', 'Konfigurasi struk & kasir disimpan');
    }

    // Backup disimpan di storage/app/backups, riwayatnya tampil di halaman Pengaturan
    public function backup()
    {
        $db = config('database.connections.mysql');
        $exe = glob('C:/laragon/bin/mysql/*/bin/mysqldump.exe')[0] ?? 'mysqldump';
        $cmd = [$exe, '--user='.$db['username'], '--host='.$db['host']];
        if ($db['password']) $cmd[] = '--password='.$db['password'];
        $cmd[] = $db['database'];
        $hasil = Process::run($cmd);
        if ($hasil->failed() || $hasil->output() === '') return back()->withErrors(['backup' => 'Backup gagal. Pastikan mysqldump tersedia.']);

        $dir = storage_path('app/backups');
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $nama = 'backup_db_'.date('Ymd_His').'.sql';
        file_put_contents($dir.'/'.$nama, $hasil->output());
        return back()->with('sukses', 'Backup berhasil disimpan: '.$nama);
    }

    public function unduh($file)
    {
        abort_unless(preg_match('/^backup_db_\d{8}(_\d{6})?\.sql$/', $file), 404);
        $path = storage_path('app/backups/'.$file);
        abort_unless(is_file($path), 404);
        return response()->download($path, $file);
    }
}
