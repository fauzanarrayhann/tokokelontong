<?php
namespace App\Support;

/**
 * Mencocokkan nama file gambar (mis. susu_uht_250_ml.jpg) dengan nama barang (mis. "Susu UHT 250 ml").
 * Murni PHP, tidak bergantung pada Laravel.
 */
class PencocokGambar
{
    public const EKSTENSI = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * @param array<int|string,string> $barang id => nama barang
     * @param string[] $file path file gambar
     * @return array{cocok: array, perkiraan: array, tanpaFile: array, fileSisa: array, dobel: array}
     */
    public static function cocokkan(array $barang, array $file): array
    {
        // 1. kelompokkan file per nama; jika ada dua file bernama sama (mis. .jpeg dan .webp), pakai yang terbaru
        $perKunci = [];
        foreach ($file as $p) {
            $kunci = self::kunci(pathinfo($p, PATHINFO_FILENAME));
            if ($kunci !== '') $perKunci[$kunci][] = $p;
        }
        $pilih = [];
        $dobel = [];
        foreach ($perKunci as $kunci => $daftar) {
            usort($daftar, fn ($a, $b) => (@filemtime($b) ?: 0) <=> (@filemtime($a) ?: 0));
            $pilih[$kunci] = $daftar[0];
            if (count($daftar) > 1) $dobel[] = ['dipakai' => $daftar[0], 'diabaikan' => array_slice($daftar, 1)];
        }

        // 2. cocok persis (tanda baca, spasi, dan huruf besar/kecil diabaikan)
        $cocok = [];
        $sisa = [];
        foreach ($barang as $id => $nama) {
            $k = self::kunci($nama);
            if (isset($pilih[$k])) {
                $cocok[$id] = $pilih[$k];
                unset($pilih[$k]);
            } else {
                $sisa[$id] = $nama;
            }
        }

        // 3. sisa: cocok perkiraan jika semua kata salah satu pihak ada di pihak lain dan kandidatnya jelas satu
        $perkiraan = [];
        foreach ($sisa as $id => $nama) {
            $tb = self::kata($nama);
            $kandidat = [];
            foreach ($pilih as $k => $p) {
                $tf = self::kata(pathinfo($p, PATHINFO_FILENAME));
                $irisan = count(array_intersect($tb, $tf));
                if ($irisan > 0 && ($irisan === count($tb) || $irisan === count($tf))) {
                    $kandidat[$k] = $irisan / count(array_unique(array_merge($tb, $tf)));
                }
            }
            arsort($kandidat);
            $skor = array_values($kandidat);
            if ($skor && (count($skor) === 1 || $skor[0] > $skor[1])) {
                $k = array_key_first($kandidat);
                $cocok[$id] = $pilih[$k];
                $perkiraan[] = $id;
                unset($pilih[$k], $sisa[$id]);
            }
        }

        return ['cocok' => $cocok, 'perkiraan' => $perkiraan, 'tanpaFile' => $sisa,
                'fileSisa' => array_values($pilih), 'dobel' => $dobel];
    }

    public static function kunci(string $s): string
    {
        return preg_replace('/[^a-z0-9]/', '', mb_strtolower($s));
    }

    /** "Susu UHT 250 ml" dan "susu_uht_250ml" sama-sama menjadi [susu, uht, 250ml] */
    public static function kata(string $s): array
    {
        $s = preg_replace('/(\d)[\s_\-]+([a-z])/u', '$1$2', mb_strtolower($s));
        return array_values(array_unique(array_filter(preg_split('/[^a-z0-9]+/', $s))));
    }
}
