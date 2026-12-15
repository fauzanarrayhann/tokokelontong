<?php
namespace App\Support;

class Csv
{
    /** Unduh CSV yang langsung rapi saat dibuka di Excel (pemisah ";" dan UTF-8 BOM). */
    public static function unduh(string $nama, array $kepala, iterable $baris)
    {
        return response()->streamDownload(function () use ($kepala, $baris) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, $kepala, ';', '"', '');
            foreach ($baris as $b) fputcsv($f, $b, ';', '"', '');
            fclose($f);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Baca CSV (pemisah ; atau ,) menjadi array asosiatif. Judul kolom dinormalkan: "Harga Jual" -> harga_jual */
    public static function baca(string $path): array
    {
        $teks = @file_get_contents($path);
        if ($teks === false) return [];
        $teks = preg_replace('/^\xEF\xBB\xBF/', '', $teks);
        $pertama = strstr($teks, "\n", true);
        if ($pertama === false) $pertama = $teks;
        $pisah = substr_count($pertama, ';') >= substr_count($pertama, ',') ? ';' : ',';

        $f = fopen('php://temp', 'r+');
        fwrite($f, $teks);
        rewind($f);
        $kepala = fgetcsv($f, 0, $pisah, '"', '');
        if (!$kepala) return [];
        $kunci = array_map(fn ($h) => strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '_', (string) $h), '_')), $kepala);

        $hasil = [];
        while (($r = fgetcsv($f, 0, $pisah, '"', '')) !== false) {
            if ($r === [null] || !array_filter($r, fn ($v) => trim((string) $v) !== '')) continue;
            $hasil[] = array_combine($kunci, array_slice(array_pad($r, count($kunci), ''), 0, count($kunci)));
        }
        fclose($f);
        return $hasil;
    }
}
