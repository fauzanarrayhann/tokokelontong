<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        // Kolom level_user bisa saja bertipe ENUM('admin','kasir') dari file .sql.
        // Diubah ke VARCHAR supaya nilai 'pembeli' bisa disimpan. Data lama tetap aman.
        DB::table('users')->whereNull('level_user')->update(['level_user' => 'kasir']);
        DB::statement("ALTER TABLE users MODIFY level_user VARCHAR(20) NOT NULL DEFAULT 'kasir'");

        // Menghubungkan akun pembeli dengan data pelanggannya
        if (!Schema::hasColumn('pelanggan', 'id_user')) {
            Schema::table('pelanggan', function (Blueprint $t) {
                $t->unsignedBigInteger('id_user')->nullable()->unique();
            });
        }
    }
};
