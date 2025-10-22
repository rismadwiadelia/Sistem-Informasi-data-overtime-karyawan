<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOutputManager extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = "string";
    protected $table = "output_karyawan";
    protected $fillable = [
        'badge',
        'name',
        'jabatan',
        'departemen',
        'tanggal',
        'model_produk',
        'jenis_pekerjaan',
        'jumlah_output',
        'catatan',
    ];
    public $timestamps = false;
}
