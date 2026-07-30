<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;

class SoetomoNews extends Model
{
    use HasFactory;

    protected $table = 'transaksi.soetomo_news';
    protected $primaryKey = 'soetomo_news_id';
    protected $fillable = [
        'kode_soetomo_news',
        'judul',
        'deskripsi',
        'instansi',
        'penulis',
        'file',
        'tanggal',
        'is_active',
    ];
}
