<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOutput extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = "string";
    protected $table = "output_karyawan";
    protected $fillable = [
        'badge',
        'nama',
        'jabatan',
        'departemen',
        'tanggal',
        'model_produk',
        'work_order',
        'jenis_pekerjaan',
        'jumlah_output',
        'catatan',
        'qty_job',
        'qty_onprogress',
    ];
    public $timestamps = false;

}
