<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan ID unik dari Firebase
            $table->string('firebase_uid')->nullable()->unique()->after('id');
            
            // Menambahkan kolom untuk menyimpan foto profil (dari Google)
            $table->string('avatar')->nullable()->after('email');
            
            // Mengubah kolom password bawaan Laravel agar boleh kosong 
            // (karena jika user login pakai Google, mereka tidak punya password di database kita)
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom jika kita melakukan rollback migration
            $table->dropColumn(['firebase_uid', 'avatar']);
            
            // Mengembalikan kolom password menjadi wajib diisi
            $table->string('password')->nullable(false)->change();
        });
    }
};