<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'master.poli';
    protected $primaryKey = 'poli_id';
    public $timestamps = false;
    protected $fillable = [
        'nama_poli',
        'kode_poli',
        'is_active',
    ];
}
