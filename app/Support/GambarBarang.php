<?php
namespace App\Support;

/**
 * Menyimpan gambar barang ke public/img/barang (diperkecil otomatis bila GD tersedia).
 * Di database hanya disimpan nama file, mis. "kl01-3f2a9c1b.jpg".
 */
class GambarBarang
{
    public const SISI_MAKS = 800; // piksel, sisi terpanjang

    public static function folder(): string
    {
        return public_path('img/barang');
    }

    /** @return string nama file yang tersimpan */
    public static function simpan(string $sumber, string $kode): string
    {
        $info = @getimagesize($sumber);
        if (!$info) throw new \InvalidArgumentException('File bukan gambar yang valid.');

        $folder = self::folder();
        if (!is_dir($folder) && !@mkdir($folder, 0775, true) && !is_dir($folder)) {
            throw new \RuntimeException('Folder gambar tidak bisa dibuat: '.$folder);
        }
        $dasar = trim(strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $kode)), '-') ?: 'barang';
        $dasar .= '-'.substr(sha1_file($sumber), 0, 8);

        $im = self::baca($sumber, $info[2]);
        if ($im) {
            [$w, $h] = [imagesx($im), imagesy($im)];
            $skala = min(1, self::SISI_MAKS / max($w, $h));
            [$nw, $nh] = [max(1, (int) round($w * $skala)), max(1, (int) round($h * $skala))];
            $out = imagecreatetruecolor($nw, $nh);
            imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255)); // latar putih untuk PNG transparan
            imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
            $nama = $dasar.'.jpg';
            $ok = imagejpeg($out, $folder.'/'.$nama, 82);
            imagedestroy($im);
            imagedestroy($out);
            if ($ok) return $nama;
        }

        // GD tidak tersedia / gagal: salin apa adanya
        $ext = image_type_to_extension($info[2], false) ?: 'jpg';
        $nama = $dasar.'.'.($ext === 'jpeg' ? 'jpg' : $ext);
        if (!@copy($sumber, $folder.'/'.$nama)) throw new \RuntimeException('Gambar gagal disimpan.');
        return $nama;
    }

    public static function hapus(?string $nama): void
    {
        if (!$nama) return;
        $path = self::folder().'/'.basename($nama);
        if (is_file($path)) @unlink($path);
    }

    private static function baca(string $path, int $tipe)
    {
        if (!function_exists('imagecreatetruecolor')) return false;
        return match ($tipe) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };
    }
}
