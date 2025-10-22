<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataProduk extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = "string";
    protected $table = "data_produk";
    protected $fillable = [
        'nama_produk',
        'jenis_produk',
        'model_produk',
        'work_order',
        'catatan',
    ];
    public $timestamps = false;
}
