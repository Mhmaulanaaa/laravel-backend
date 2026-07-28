<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;

class Inovasi extends Model
{
    use HasFactory;

    protected $table = 'transaksi.inovasi';
    protected $primaryKey = 'inovasi_id';
    protected $fillable = [
        'kode_inovasi',
        'judul',
        'deskripsi',
        'file',
        'tanggal',
        'is_active',
    ];
}
