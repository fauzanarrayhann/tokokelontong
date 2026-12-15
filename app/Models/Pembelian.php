<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];
}
