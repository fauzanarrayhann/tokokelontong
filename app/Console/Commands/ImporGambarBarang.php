<?php
namespace App\Console\Commands;
use App\Models\Barang;
use App\Support\{GambarBarang, PencocokGambar};
use Illuminate\Console\Command;

class ImporGambarBarang extends Command
{
    protected $signature = 'barang:impor-gambar
        {folder : Folder berisi file gambar (nama file = nama barang, mis. susu_kaleng.jpg)}
        {--cek : Hanya tampilkan hasil pencocokan, tidak menyimpan apa pun}
        {--timpa : Ganti juga gambar barang yang sudah punya gambar}';
    protected $description = 'Cocokkan file gambar dengan nama barang, lalu pasang sebagai gambar barang';

    public function handle(): int
    {
        $folder = rtrim($this->argument('folder'), '\\/');
        if (!is_dir($folder)) {
            $this->error("Folder tidak ditemukan: {$folder}");
            return self::FAILURE;
        }
        $file = [];
        foreach (scandir($folder) as $nama) {
            $p = $folder.DIRECTORY_SEPARATOR.$nama;
            if (is_file($p) && in_array(strtolower(pathinfo($p, PATHINFO_EXTENSION)), PencocokGambar::EKSTENSI)) $file[] = $p;
        }
        if (!$file) {
            $this->error('Tidak ada file .jpg, .jpeg, .png, atau .webp di folder itu.');
            return self::FAILURE;
        }

        $semua = Barang::orderBy('kode_barang')->get()->keyBy('id_barang');
        $hasil = PencocokGambar::cocokkan($semua->pluck('nama_barang', 'id_barang')->all(), $file);

        $baris = [];
        foreach ($hasil['cocok'] as $id => $path) {
            $b = $semua[$id];
            $ket = $b->gambar && !$this->option('timpa') ? 'dilewati (sudah punya gambar)'
                : (in_array($id, $hasil['perkiraan']) ? 'perkiraan, periksa' : 'cocok');
            $baris[] = [$b->kode_barang, $b->nama_barang, basename($path), $ket];
        }
        usort($baris, fn ($a, $b) => strcmp($a[0], $b[0]));
        $this->table(['Kode', 'Nama Barang', 'File', 'Keterangan'], $baris);

        foreach ($hasil['dobel'] as $d) {
            $this->warn('Ada file kembar: dipakai '.basename($d['dipakai']).', diabaikan '
                .implode(', ', array_map('basename', $d['diabaikan'])).' (dipilih yang paling baru diubah).');
        }
        foreach ($hasil['tanpaFile'] as $id => $nama) {
            $this->warn("Belum ada gambar untuk: {$semua[$id]->kode_barang} {$nama}");
        }
        foreach ($hasil['fileSisa'] as $p) {
            $this->warn('File tidak cocok dengan barang mana pun: '.basename($p));
        }

        if ($this->option('cek')) {
            $this->info('Mode cek: belum ada yang disimpan. Jalankan tanpa --cek untuk memasang gambar.');
            return self::SUCCESS;
        }

        $ok = 0;
        foreach ($hasil['cocok'] as $id => $path) {
            $b = $semua[$id];
            if ($b->gambar && !$this->option('timpa')) continue;
            try {
                $nama = GambarBarang::simpan($path, $b->kode_barang);
            } catch (\Throwable $e) {
                $this->error("{$b->kode_barang}: ".$e->getMessage());
                continue;
            }
            $lama = $b->gambar;
            $b->update(['gambar' => $nama]);
            if ($lama && $lama !== $nama) GambarBarang::hapus($lama);
            $ok++;
        }
        $this->info("{$ok} gambar berhasil dipasang.");
        return self::SUCCESS;
    }
}
