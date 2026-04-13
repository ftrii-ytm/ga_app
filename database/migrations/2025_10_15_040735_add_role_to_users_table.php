<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration: menambah kolom 'role' ke tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom role
            $table->enum('role', ['pengajuan', 'keuangan', 'payment'])
                  ->default('pengajuan')
                  ->after('email'); // letakkan setelah kolom email (biar rapi)
        });
    }

    /**
     * Undo migration: hapus kolom 'role'.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
