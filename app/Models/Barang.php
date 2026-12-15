<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    public const STOK_MENIPIS = 10; // stok di bawah angka ini dianggap menipis

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $timestamps = false;
    protected $guarded = [];
}
