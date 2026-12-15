<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        // Transaksi: metode pembayaran + jam transaksi
        if (!Schema::hasColumn('transaksi', 'metode')) {
            Schema::table('transaksi', fn (Blueprint $t) => $t->string('metode', 10)->default('Tunai'));
        }
        if (!Schema::hasColumn('transaksi', 'waktu')) {
            Schema::table('transaksi', fn (Blueprint $t) => $t->time('waktu')->nullable());
        }

        // Barang: kategori (barang lama diisi otomatis berdasarkan namanya)
        if (!Schema::hasColumn('barang', 'kategori')) {
            Schema::table('barang', fn (Blueprint $t) => $t->string('kategori', 50)->nullable());
        }
        $kategori = [
            'Sembako' => ['Susu Kaleng', 'Beras 1 Kg', 'Gula Pasir 1 Kg', 'Tepung Terigu 1 Kg', 'Telur Ayam 1 Kg', 'Susu Kental Manis'],
            'Mi Instan' => ['Indomie Goreng', 'Indomie Kuah Ayam Bawang', 'Mi Telur'],
            'Minyak' => ['Minyak Goreng 1 Liter'],
            'Kopi & Teh' => ['Kopi Sachet', 'Teh Celup'],
            'Bumbu Dapur' => ['Kecap Manis Sachet', 'Saus Sambal Sachet', 'Garam 250 Gram', 'Penyedap Rasa'],
            'Minuman' => ['Air Mineral 600 ml', 'Teh Botol', 'Susu UHT 250 ml'],
            'Kebersihan' => ['Deterjen 500 Gram', 'Sabun Cuci Piring'],
            'Perawatan Diri' => ['Sabun Mandi', 'Pasta Gigi', 'Sampo Sachet', 'Pasta Gigi Sachet'],
            'Snack & Roti' => ['Biskuit Kaleng Kecil', 'Wafer Cokelat', 'Roti Kemasan', 'Permen Sachet'],
            'Lain-lain' => ['Korek Api Gas'],
        ];
        foreach ($kategori as $nama => $barang) {
            DB::table('barang')->whereNull('kategori')->whereIn('nama_barang', $barang)->update(['kategori' => $nama]);
        }

        // User: waktu login terakhir
        if (!Schema::hasColumn('users', 'terakhir_login')) {
            Schema::table('users', fn (Blueprint $t) => $t->dateTime('terakhir_login')->nullable());
        }

        // Pengaturan toko: pemilik + konfigurasi struk & kasir
        Schema::table('pengaturan', function (Blueprint $t) {
            if (!Schema::hasColumn('pengaturan', 'pemilik')) $t->string('pemilik', 100)->nullable();
            if (!Schema::hasColumn('pengaturan', 'cetak_otomatis')) $t->boolean('cetak_otomatis')->default(true);
            if (!Schema::hasColumn('pengaturan', 'tampil_pajak')) $t->boolean('tampil_pajak')->default(true);
            if (!Schema::hasColumn('pengaturan', 'qris_aktif')) $t->boolean('qris_aktif')->default(true);
            if (!Schema::hasColumn('pengaturan', 'footer_struk')) $t->string('footer_struk')->default('Terima Kasih Atas Kunjungan Anda!');
        });
    }
};
