<?php
namespace App\Support;
use Illuminate\Http\Request;

/** Membersihkan nilai filter dari query string (menolak array dan format tanggal yang salah). */
class Saring
{
    public static function teks(Request $r, string $kunci): string
    {
        $v = $r->query($kunci);
        return is_string($v) ? trim($v) : '';
    }

    public static function tanggal(Request $r, string $kunci): ?string
    {
        $v = self::teks($r, $kunci);
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false ? $v : null;
    }

    public static function pilih(Request $r, string $kunci, array $boleh, string $default = ''): string
    {
        $v = self::teks($r, $kunci);
        return in_array($v, $boleh, true) ? $v : $default;
    }
}
