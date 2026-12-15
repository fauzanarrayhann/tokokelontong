<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['cetak_otomatis' => 'boolean', 'tampil_pajak' => 'boolean', 'qris_aktif' => 'boolean'];
}
