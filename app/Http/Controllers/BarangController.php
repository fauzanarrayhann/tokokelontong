<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Support\{Csv, GambarBarang, Saring};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangController extends Controller
{
    public function index(Request $r)
    {
        $batas = Barang::STOK_MENIPIS;
        $q = Barang::query();
        if (($kata = Saring::teks($r, 'q')) !== '') {
            $q->where(fn ($w) => $w->where('nama_barang', 'like', '%'.$kata.'%')
                ->orWhere('kode_barang', 'like', '%'.$kata.'%')->orWhere('kategori', 'like', '%'.$kata.'%'));
        }
        if (($kat = Saring::teks($r, 'kategori')) !== '') $q->where('kategori', $kat);
        match (Saring::pilih($r, 'status', ['aman', 'menipis', 'habis'])) {
            'aman' => $q->where('stok', '>=', $batas),
            'menipis' => $q->where('stok', '<', $batas),
            'habis' => $q->where('stok', '<=', 0),
            default => null,
        };
        match (Saring::pilih($r, 'urut', ['terbaru', 'nama', 'stok', 'harga'], 'kode')) {
            'terbaru' => $q->orderByDesc('id_barang'),
            'nama' => $q->orderBy('nama_barang'),
            'stok' => $q->orderBy('stok')->orderBy('kode_barang'),
            'harga' => $q->orderByDesc('harga_jual'),
            default => $q->orderBy('kode_barang'),
        };

        $stat = [
            'total' => Barang::count(),
            'kategori' => Barang::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori'),
            'aman' => Barang::where('stok', '>=', $batas)->count(),
            'menipis' => Barang::where('stok', '<', $batas)->count(),
            'nilai' => (float) Barang::sum(DB::raw('stok * harga_beli')),
        ];
        return view('barang.index', [
            'data' => $q->paginate(10)->withQueryString(), 'stat' => $stat, 'batas' => $batas,
            'daftarKategori' => $this->kategori(),
        ]);
    }

    public function create() { return view('barang.form', ['b' => new Barang, 'kategori' => $this->kategori()]); }
    public function edit($id) { return view('barang.form', ['b' => Barang::findOrFail($id), 'kategori' => $this->kategori()]); }
    public function store(Request $r) { return $this->simpan($r, new Barang); }
    public function update(Request $r, $id) { return $this->simpan($r, Barang::findOrFail($id)); }

    public function destroy($id)
    {
        $b = Barang::findOrFail($id);
        $b->delete();
        GambarBarang::hapus($b->gambar);
        return back()->with('sukses', 'Barang dihapus');
    }

    public function ekspor()
    {
        $baris = Barang::orderBy('kode_barang')->get()->map(fn ($b) => [
            $b->kode_barang, $b->nama_barang, $b->kategori, (float) $b->harga_beli, (float) $b->harga_jual, $b->stok]);
        return Csv::unduh('katalog_barang_'.date('Ymd').'.csv',
            ['kode_barang', 'nama_barang', 'kategori', 'harga_beli', 'harga_jual', 'stok'], $baris);
    }

    // Import CSV: barang dengan kode yang sudah ada diperbarui, kode baru ditambahkan
    public function impor(Request $r)
    {
        $r->validate(['berkas' => 'required|file|extensions:csv,txt|max:2048'], [
            'berkas.required' => 'Pilih file CSV terlebih dahulu.', 'berkas.extensions' => 'File harus berformat .csv',
            'berkas.max' => 'Ukuran file maksimal 2 MB.']);
        $baris = Csv::baca($r->file('berkas')->getRealPath());
        if (!$baris) return back()->withErrors(['berkas' => 'File kosong atau judul kolom tidak terbaca.']);

        $ambil = function (array $b, array $nama) {
            foreach ($nama as $n) if (isset($b[$n]) && trim((string) $b[$n]) !== '') return trim((string) $b[$n]);
            return '';
        };
        $angka = fn (string $v) => (int) preg_replace('/\D/', '', $v);
        $baru = $ubah = 0;
        $gagal = [];
        DB::transaction(function () use ($baris, $ambil, $angka, &$baru, &$ubah, &$gagal) {
            foreach ($baris as $i => $b) {
                $kode = $ambil($b, ['kode_barang', 'kode']);
                $nama = $ambil($b, ['nama_barang', 'nama']);
                $jual = $ambil($b, ['harga_jual', 'jual']);
                if ($kode === '' || $nama === '' || $jual === '') { $gagal[] = 'baris '.($i + 2).' (kode, nama, atau harga jual kosong)'; continue; }
                $isi = ['nama_barang' => $nama, 'kategori' => $ambil($b, ['kategori']) ?: null,
                    'harga_beli' => $angka($ambil($b, ['harga_beli', 'beli'])), 'harga_jual' => $angka($jual), 'stok' => $angka($ambil($b, ['stok']))];
                $ada = Barang::where('kode_barang', $kode)->first();
                if ($ada) { $ada->update($isi); $ubah++; } else { Barang::create(['kode_barang' => $kode] + $isi); $baru++; }
            }
        });
        $pesan = "Import selesai: {$baru} barang baru, {$ubah} diperbarui.";
        if ($gagal) $pesan .= ' '.count($gagal).' baris dilewati: '.implode('; ', array_slice($gagal, 0, 3)).'.';
        return redirect()->route('barang.index')->with('sukses', $pesan);
    }

    private function kategori()
    {
        return Barang::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->orderBy('kategori')->pluck('kategori');
    }

    private function simpan(Request $r, Barang $b)
    {
        $d = $r->validate([
            'kode_barang' => 'required|max:20|unique:barang,kode_barang,'.($b->id_barang ?? 'NULL').',id_barang',
            'nama_barang' => 'required|max:100', 'kategori' => 'nullable|max:50', 'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0', 'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Coba file yang lebih kecil.',
        ]);
        $lama = $b->gambar;
        $b->fill(Arr::except($d, 'gambar'));
        if ($r->hasFile('gambar')) {
            try {
                $b->gambar = GambarBarang::simpan($r->file('gambar')->getRealPath(), $d['kode_barang']);
            } catch (\InvalidArgumentException $e) {
                throw ValidationException::withMessages(['gambar' => $e->getMessage()]);
            }
        } elseif ($r->boolean('hapus_gambar')) {
            $b->gambar = null;
        }
        $b->save();
        if ($lama && $lama !== $b->gambar) GambarBarang::hapus($lama);
        return redirect()->route('barang.index')->with('sukses', 'Barang disimpan');
    }
}
