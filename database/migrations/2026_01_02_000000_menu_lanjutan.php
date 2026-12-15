<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $t) {
            $t->id();
            $t->date('tanggal');
            $t->string('supplier', 100);
            $t->string('nama_barang', 100);
            $t->integer('jumlah');
            $t->decimal('harga_beli', 12, 2);
            $t->decimal('total', 12, 2);
        });
        Schema::create('pengaturan', function (Blueprint $t) {
            $t->id();
            $t->string('nama_toko', 100);
            $t->string('alamat')->nullable();
            $t->string('telepon', 30)->nullable();
        });
        DB::table('pengaturan')->insert(['nama_toko' => 'Toko Kelontong']);
    }
};
