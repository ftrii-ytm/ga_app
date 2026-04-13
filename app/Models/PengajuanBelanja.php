<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBelanja extends Model
{
    use HasFactory;

    // Tentukan nama tabel (kalau tidak sesuai dengan konvensi Laravel)
    protected $table = 'pengajuan_belanjas';

    // Tentukan kolom mana saja yang boleh diisi (mass assignable)
    protected $fillable = [
        'user_id',
        'nama_pengajuan',
        'nama_barang',
        'jumlah',
        'satuan',
        'kategori',
        'keterangan',
        'status', // nanti bisa dipakai untuk approve (pending, disetujui, ditolak)
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
