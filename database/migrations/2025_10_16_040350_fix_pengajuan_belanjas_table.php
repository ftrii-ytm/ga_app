<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_belanjas', function (Blueprint $table) {
            if (!Schema::hasColumn('pengajuan_belanjas', 'nama_barang')) {
                $table->string('nama_barang')->after('user_id');
            }
            if (!Schema::hasColumn('pengajuan_belanjas', 'jumlah')) {
                $table->integer('jumlah')->after('nama_barang');
            }
            if (!Schema::hasColumn('pengajuan_belanjas', 'satuan')) {
                $table->string('satuan')->nullable()->after('jumlah');
            }
            if (!Schema::hasColumn('pengajuan_belanjas', 'kategori')) {
                $table->string('kategori')->nullable()->after('satuan');
            }
            if (!Schema::hasColumn('pengajuan_belanjas', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_belanjas', function (Blueprint $table) {
            $table->dropColumn(['nama_barang', 'jumlah', 'satuan', 'kategori', 'keterangan']);
        });
    }
};
