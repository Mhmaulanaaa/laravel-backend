<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'master.obat';
    protected $primaryKey = 'obat_id';
    public $incrementing = false;
    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'stok',
        'harga',
        'satuan',
        'is_active',
    ];
}
