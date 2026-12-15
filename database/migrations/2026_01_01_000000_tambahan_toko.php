<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Hash, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->rememberToken();
            $t->string('email', 100)->nullable()->unique();
            $t->string('status', 10)->default('Aktif');
        });
        foreach (DB::table('users')->get() as $u) {
            DB::table('users')->where('id_user', $u->id_user)->update([
                'email' => $u->username.'@gmail.com', 'password' => Hash::make($u->password)]);
        }
    }
};
